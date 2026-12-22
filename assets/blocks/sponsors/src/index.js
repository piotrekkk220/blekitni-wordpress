import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } from '@wordpress/block-editor';
import { Button, PanelBody, TextControl } from '@wordpress/components';
import EditableText from '../../../../src/editor/editable-text';
import metadata from '../block.json';
import './editor.scss';
registerBlockType(metadata.name, {
  edit: ({ attributes: a, setAttributes }) => {
    const partners = a.partners || [],
      update = (i, key, value) =>
        setAttributes({ partners: partners.map((p, n) => (n === i ? { ...p, [key]: value } : p)) });
    return (
      <>
        <InspectorControls>
          <PanelBody title="Partnerzy - logotypy i linki">
            {partners.map((p, i) => (
              <div className="blekitni-sponsors-editor-logo" key={i}>
                <strong>Partner {i + 1}</strong>
                {p.imageUrl && <img src={p.imageUrl} alt="" />}
                <MediaUploadCheck>
                  <MediaUpload
                    allowedTypes={['image']}
                    onSelect={(m) => update(i, 'imageUrl', m.url)}
                    render={({ open }) => (
                      <Button variant="secondary" onClick={open}>
                        Zmień logo
                      </Button>
                    )}
                  />
                </MediaUploadCheck>
                <TextControl label="Link partnera" value={p.link} onChange={(v) => update(i, 'link', v)} />
                <Button
                  isDestructive
                  onClick={() => setAttributes({ partners: partners.filter((_, n) => n !== i) })}
                >
                  Usuń partnera
                </Button>
              </div>
            ))}
            <Button
              variant="primary"
              onClick={() =>
                setAttributes({ partners: [...partners, { imageUrl: '', alt: 'Nazwa partnera', link: '' }] })
              }
            >
              Dodaj partnera
            </Button>
          </PanelBody>
        </InspectorControls>
        <section {...useBlockProps({ className: 'sponsors-section blekitni-inline-editor' })}>
          <div className="sponsors-container">
            <EditableText
              tagName="p"
              className="sponsors-eyebrow"
              value={a.eyebrow}
              onChange={(eyebrow) => setAttributes({ eyebrow })}
            />
            <EditableText
              tagName="h2"
              className="sponsors-title"
              value={a.title}
              onChange={(title) => setAttributes({ title })}
            />
            <div className="sponsor-slider">
              <div className="sponsor-slider-track">
                <div className="sponsor-slider-list">
                  {partners.map((p, i) => (
                    <div className="sponsor-slider-item" key={i}>
                      {p.imageUrl ? <img src={p.imageUrl} alt="" /> : <span>Wybierz logo partnera</span>}
                      <EditableText
                        tagName="span"
                        className="sponsor-name"
                        value={p.alt}
                        onChange={(v) => update(i, 'alt', v)}
                        placeholder="Nazwa partnera"
                      />
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>
        </section>
      </>
    );
  },
  save: () => null,
});
