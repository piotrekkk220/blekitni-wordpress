import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } from '@wordpress/block-editor';
import { Button, PanelBody, TextControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import EditableText from '../../../../src/editor/editable-text';
import metadata from '../block.json';
import './editor.scss';
const blank = {
  imageUrl: '',
  title: 'Nowy slajd',
  text: 'Wpisz opis',
  buttonText: 'Dowiedz się więcej',
  buttonUrl: '',
};
registerBlockType(metadata.name, {
  edit: ({ attributes, setAttributes }) => {
    const [selected, setSelected] = useState(0),
      slides = attributes.slides || [],
      index = Math.min(selected, Math.max(0, slides.length - 1)),
      slide = slides[index];
    const update = (i, key, value) =>
      setAttributes({ slides: slides.map((s, n) => (n === i ? { ...s, [key]: value } : s)) });
    return (
      <>
        <InspectorControls>
          <PanelBody title="Zdjęcia i linki slajdów">
            {slides.map((s, i) => (
              <div key={i}>
                <h3>Slajd {i + 1}</h3>
                <MediaUploadCheck>
                  <MediaUpload
                    allowedTypes={['image']}
                    onSelect={(m) => update(i, 'imageUrl', m.url)}
                    render={({ open }) => (
                      <Button variant="secondary" onClick={open}>
                        Zmień zdjęcie
                      </Button>
                    )}
                  />
                </MediaUploadCheck>
                <TextControl
                  label="Link przycisku"
                  value={s.buttonUrl}
                  onChange={(v) => update(i, 'buttonUrl', v)}
                />
                <Button
                  isDestructive
                  onClick={() => setAttributes({ slides: slides.filter((_, n) => n !== i) })}
                >
                  Usuń slajd
                </Button>
              </div>
            ))}
            <Button
              variant="primary"
              onClick={() => {
                setAttributes({ slides: [...slides, blank] });
                setSelected(slides.length);
              }}
            >
              Dodaj slajd
            </Button>
          </PanelBody>
        </InspectorControls>
        <div {...useBlockProps({ className: 'blekitni-inline-editor' })}>
          <div className="blekitni-preview-toolbar">
            {slides.map((s, i) => (
              <Button key={i} variant={i === index ? 'primary' : 'secondary'} onClick={() => setSelected(i)}>
                Slajd {i + 1}
              </Button>
            ))}
          </div>
          <section className="projects-slider-section">
            {slide ? (
              <div className="projects-slider">
                <article className="projects-slider-slide active">
                  {slide.imageUrl ? (
                    <img className="projects-slider-image" src={slide.imageUrl} alt="" />
                  ) : (
                    <div className="projects-slider-placeholder">Wybierz zdjęcie w ustawieniach bloku</div>
                  )}
                  <div className="projects-slider-content">
                    <EditableText
                      tagName="h2"
                      value={slide.title}
                      onChange={(v) => update(index, 'title', v)}
                    />
                    <EditableText tagName="p" value={slide.text} onChange={(v) => update(index, 'text', v)} />
                    <EditableText
                      tagName="span"
                      className="projects-slider-button"
                      value={slide.buttonText}
                      onChange={(v) => update(index, 'buttonText', v)}
                    />
                  </div>
                </article>
              </div>
            ) : (
              <Button variant="primary" onClick={() => setAttributes({ slides: [blank] })}>
                Dodaj pierwszy slajd
              </Button>
            )}
          </section>
        </div>
      </>
    );
  },
  save: () => null,
});
