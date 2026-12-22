import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } from '@wordpress/block-editor';
import { Button, PanelBody, TextControl } from '@wordpress/components';
import EditableText from '../../../../src/editor/editable-text';
import metadata from '../block.json';
import { useState } from '@wordpress/element';
const ImageControl = ({ label, onChange }) => (
  <MediaUploadCheck>
    <MediaUpload
      allowedTypes={['image']}
      onSelect={(m) => onChange(m.url)}
      render={({ open }) => (
        <Button variant="secondary" onClick={open}>
          {label}
        </Button>
      )}
    />
  </MediaUploadCheck>
);
const theme = () => window.blekitniHeroSettings?.themeUrl || '/wp-content/themes/blekitni-premium';
registerBlockType(metadata.name, {
  edit: ({ attributes: a, setAttributes }) => {
    const cards = a.featureCards || [];
    const images = a.images ?? [
      a.backgroundImageUrl || theme() + '/assets/images/tlo1.webp',
      a.secondaryImageUrl || theme() + '/assets/images/tlo2.webp',
    ];
    const [selectedImage, setSelectedImage] = useState(0);
    const imageControls = (
      <PanelBody title="Zdjęcia hero">
        {images.map((url, i) => (
          <div key={i} style={{ marginBottom: 16 }}>
            <img
              src={url}
              alt={'Zdjęcie ' + (i + 1)}
              style={{ width: '100%', height: 90, objectFit: 'cover' }}
            />
            <Button onClick={() => setSelectedImage(i)}>Podgląd {i + 1}</Button>
            <ImageControl
              label="Zmień zdjęcie"
              onChange={(value) => setAttributes({ images: images.map((src, n) => (n === i ? value : src)) })}
            />
            <Button
              disabled={i === 0}
              onClick={() => {
                const next = [...images];
                [next[i - 1], next[i]] = [next[i], next[i - 1]];
                setAttributes({ images: next });
                setSelectedImage(i - 1);
              }}
            >
              Przesuń wcześniej
            </Button>
            <Button
              isDestructive
              onClick={() => {
                setAttributes({ images: images.filter((_, n) => n !== i) });
                setSelectedImage(0);
              }}
            >
              Usuń zdjęcie
            </Button>
          </div>
        ))}
        <ImageControl
          label="Dodaj zdjęcie do hero"
          onChange={(url) => {
            setAttributes({ images: [...images, url] });
            setSelectedImage(images.length);
          }}
        />
      </PanelBody>
    );
    const updateCard = (index, key, value) =>
      setAttributes({
        featureCards: cards.map((card, i) => (i === index ? { ...card, [key]: value } : card)),
      });
    const text = (key, tagName, className) => (
      <EditableText
        tagName={tagName}
        className={className}
        value={a[key]}
        onChange={(value) => setAttributes({ [key]: value })}
        placeholder="Wpisz tekst…"
      />
    );
    return (
      <>
        <InspectorControls>
          <PanelBody title="Linki przycisków">
            <TextControl
              label="Link głównego przycisku"
              value={a.buttonUrl}
              onChange={(buttonUrl) => setAttributes({ buttonUrl })}
            />
            <TextControl
              label="Link drugiego przycisku"
              value={a.secondaryButtonUrl}
              onChange={(secondaryButtonUrl) => setAttributes({ secondaryButtonUrl })}
            />
          </PanelBody>
          {imageControls}
          <PanelBody title="Ilustracje i linki kafelków" initialOpen={false}>
            {cards.map((card, i) => (
              <div key={i}>
                <h3>Kafelek {i + 1}</h3>
                <TextControl label="Link" value={card.url} onChange={(v) => updateCard(i, 'url', v)} />
                <ImageControl label="Zmień ilustrację" onChange={(v) => updateCard(i, 'imageUrl', v)} />
                <Button
                  isDestructive
                  onClick={() => setAttributes({ featureCards: cards.filter((_, n) => n !== i) })}
                >
                  Usuń kafelek
                </Button>
              </div>
            ))}
            <Button
              variant="secondary"
              onClick={() =>
                setAttributes({
                  featureCards: [...cards, { title: 'Nowy kafelek', text: 'Opis', url: '', imageUrl: '' }],
                })
              }
            >
              Dodaj kafelek
            </Button>
          </PanelBody>
        </InspectorControls>
        <section {...useBlockProps({ className: 'hero-slider-section blekitni-inline-editor' })}>
          <div className="hero-slider">
            {images.length > 0 && (
              <div className="hero-slide active">
                <img className="hero-slide-image" src={images[selectedImage] || images[0]} alt="" />
              </div>
            )}
          </div>
          <div className="hero-container">
            <div className="hero-content">
              <div className="hero-badge">
                <i className="fas fa-futbol" />
                {text('badge', 'span')}
              </div>
              <h1 className="hero-title">
                {text('titleFirst', 'span')}
                <br />
                {text('titleSecond', 'span')} {text('titleHighlight', 'span', 'highlight')}
              </h1>
              {text('subtitle', 'p', 'hero-subtitle')}
              <div className="hero-actions">
                {text('buttonText', 'span', 'hero-btn')}
                {text('secondaryButtonText', 'span', 'hero-btn hero-btn-secondary')}
              </div>
            </div>
            <div className="hero-features-grid">
              {cards.map((card, i) => (
                <div className="feature-card" key={i}>
                  {card.imageUrl && (
                    <div className="card-icon-wrapper">
                      <img
                        className="card-icon"
                        src={card.imageUrl.startsWith('/assets/') ? theme() + card.imageUrl : card.imageUrl}
                        alt=""
                      />
                    </div>
                  )}
                  <EditableText tagName="h3" value={card.title} onChange={(v) => updateCard(i, 'title', v)} />
                  <EditableText
                    tagName="p"
                    value={card.text}
                    onChange={(v) => updateCard(i, 'text', v)}
                    placeholder="Opis kafelka"
                  />
                </div>
              ))}
            </div>
          </div>
        </section>
      </>
    );
  },
  save: () => null,
});
