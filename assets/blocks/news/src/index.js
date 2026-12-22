import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import EditableText from '../../../../src/editor/editable-text';
import metadata from '../block.json';
registerBlockType(metadata.name, {
  edit: ({ attributes, setAttributes }) => (
    <>
      <InspectorControls>
        <PanelBody title="Ustawienia aktualności">
          <RangeControl
            label="Liczba wpisów"
            value={attributes.postsToShow}
            onChange={(postsToShow) => setAttributes({ postsToShow })}
            min={1}
            max={12}
          />
          <p>Treści poszczególnych artykułów zmienisz w menu Wpisy.</p>
        </PanelBody>
      </InspectorControls>
      <section {...useBlockProps({ className: 'news-section blekitni-inline-editor' })}>
        <div className="news-container">
          <div className="news-section-heading">
            <div className="news-section-copy">
              <p className="news-eyebrow">Z życia Akademii</p>
              <EditableText
                tagName="h2"
                className="section-title"
                value={attributes.title}
                onChange={(title) => setAttributes({ title })}
              />
            </div>
            <span className="news-all-link">Wszystkie aktualności</span>
          </div>
          <div className="blekitni-news-cards-preview blekitni-live-preview">
            <ServerSideRender
              block={metadata.name}
              attributes={{ postsToShow: attributes.postsToShow, title: '' }}
            />
          </div>
        </div>
      </section>
    </>
  ),
  save: () => null,
});
