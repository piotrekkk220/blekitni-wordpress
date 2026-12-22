import { registerBlockType, registerBlockVariation, createBlock } from '@wordpress/blocks';
import { InspectorControls, BlockControls, useBlockProps } from '@wordpress/block-editor';
import {
  PanelBody,
  TextControl,
  TextareaControl,
  SelectControl,
  Button,
  ToggleControl,
} from '@wordpress/components';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { registerPlugin } from '@wordpress/plugins';
import { useSelect, useDispatch } from '@wordpress/data';
import domReady from '@wordpress/dom-ready';
import mapMetadata from '../../assets/blocks/facilities-map/block.json';
import listMetadata from '../../assets/blocks/content-list/block.json';
import ServerSideRender from '@wordpress/server-side-render';
import teamMetadata from '../../assets/blocks/team-profile/block.json';
import { addFilter } from '@wordpress/hooks';
import { ToolbarGroup, ToolbarButton } from '@wordpress/components';

const newCounter = () =>
  createBlock('core/group', { className: 'blekitni-stat' }, [
    createBlock('core/paragraph', { className: 'blekitni-stat-number', content: '0' }),
    createBlock('core/paragraph', { content: 'Nowy licznik' }),
  ]);
addFilter('editor.BlockEdit', 'blekitni/counter-controls', (BlockEdit) => (props) => {
  const { insertBlocks, removeBlock } = useDispatch('core/block-editor');
  const state = useSelect(
    (select) => {
      const s = select('core/block-editor');
      return { parent: s.getBlockRootClientId(props.clientId), count: s.getBlockCount(props.clientId) };
    },
    [props.clientId],
  );
  const classes = (props.attributes.className || '').split(' ');
  const grid = props.name === 'core/group' && classes.includes('blekitni-stats-grid');
  const counter = props.name === 'core/group' && classes.includes('blekitni-stat');
  return (
    <>
      <BlockEdit {...props} />
      {(grid || counter) && (
        <BlockControls>
          <ToolbarGroup>
            <ToolbarButton
              icon="plus-alt2"
              onClick={() =>
                insertBlocks(
                  newCounter(),
                  grid ? state.count : undefined,
                  grid ? props.clientId : state.parent,
                )
              }
            >
              Dodaj licznik
            </ToolbarButton>
            {counter && (
              <ToolbarButton icon="trash" onClick={() => removeBlock(props.clientId)}>
                Usuń licznik
              </ToolbarButton>
            )}
          </ToolbarGroup>
        </BlockControls>
      )}
      {grid && (
        <Button variant="secondary" onClick={() => insertBlocks(newCounter(), state.count, props.clientId)}>
          Dodaj licznik
        </Button>
      )}
    </>
  );
});

const heading = (content, level = 2, style = '') => [
  'core/heading',
  { content, level, ...(style ? { className: 'is-style-' + style } : {}) },
];
const paragraph = (content) => ['core/paragraph', { content }];
const groupVariations = [
  ['banner', 'Panel gradientowy', 'Nagłówek na granatowym tle', [heading('Tytuł wyróżnionej sekcji')]],
  [
    'section',
    'Sekcja z nagłówkiem',
    'Nagłówek z pionową i poziomą kreską oraz treść',
    [heading('Tytuł sekcji', 3, 'blekitni-lines'), paragraph('Wpisz treść sekcji…')],
  ],
  [
    'note',
    'Wyróżniona informacja',
    'Jasny panel z pionową kreską',
    [heading('Ważna informacja', 3), paragraph('Wpisz treść…')],
  ],
  [
    'card',
    'Karta treści',
    'Biała karta na tekst, obraz lub przyciski',
    [heading('Tytuł karty', 3), paragraph('Wpisz treść…')],
  ],
  ['intro', 'Wprowadzenie', 'Większy tekst wprowadzający', [paragraph('Wpisz wprowadzenie do strony…')]],
];
domReady(() => {
  registerBlockVariation('core/file', {
    name: 'blekitni-download',
    title: 'Błękitni - Plik do pobrania',
    description: 'Wybierz dokument z Biblioteki mediów lub prześlij PDF, DOCX czy inny plik.',
    category: 'blekitni',
    icon: 'download',
    attributes: { className: 'blekitni-download', showDownloadButton: true, displayPreview: false },
    scope: ['inserter'],
  });
  groupVariations.forEach(([name, title, description, innerBlocks]) =>
    registerBlockVariation('core/group', {
      name: 'blekitni-' + name,
      title: 'Błękitni - ' + title,
      description,
      category: 'blekitni',
      icon: 'layout',
      attributes: { className: 'is-style-blekitni-' + name, metadata: { name: title } },
      innerBlocks,
      scope: ['inserter'],
      isActive: (attrs) => attrs.className?.split(' ').includes('is-style-blekitni-' + name),
    }),
  );
  [
    ['accent', 'Nagłówek z pionową kreską'],
    ['divider', 'Nagłówek z poziomą linią'],
    ['lines', 'Nagłówek z obiema liniami'],
  ].forEach(([name, title]) =>
    registerBlockVariation('core/heading', {
      name: 'blekitni-' + name,
      title: 'Błękitni - ' + title,
      category: 'blekitni',
      icon: 'heading',
      attributes: { level: 3, className: 'is-style-blekitni-' + name },
      scope: ['inserter'],
      isActive: (attrs) => attrs.className?.split(' ').includes('is-style-blekitni-' + name),
    }),
  );
  [['vertical', 'Linia pionowa']].forEach(([name, title]) =>
    registerBlockVariation('core/separator', {
      name: 'blekitni-' + name,
      title: 'Błękitni - ' + title,
      category: 'blekitni',
      attributes: { className: 'is-style-blekitni-' + name },
      scope: ['inserter'],
      isActive: (attrs) => attrs.className?.includes('is-style-blekitni-' + name),
    }),
  );
});
registerBlockType(mapMetadata, {
  edit: ({ attributes, setAttributes }) => {
    const locations = attributes.locations || [];
    const update = (index, key, value) =>
      setAttributes({
        locations: locations.map((item, i) => (i === index ? { ...item, [key]: value } : item)),
      });
    return (
      <>
        <InspectorControls>
          <PanelBody title="Obiekty na mapie">
            {locations.map((item, index) => (
              <div
                key={index}
                style={{ borderBottom: '1px solid #ddd', paddingBottom: 16, marginBottom: 16 }}
              >
                <TextControl
                  label="Nazwa"
                  value={item.name}
                  onChange={(value) => update(index, 'name', value)}
                />
                <TextControl
                  label="Adres"
                  value={item.address}
                  onChange={(value) => update(index, 'address', value)}
                />
                <TextControl
                  label="Link do wskazówek dojazdu"
                  value={item.googleMapsUrl}
                  onChange={(value) => update(index, 'googleMapsUrl', value)}
                />
                <TextControl
                  label="Szerokość geograficzna"
                  type="number"
                  step="any"
                  value={item.lat}
                  onChange={(value) => update(index, 'lat', value)}
                />
                <TextControl
                  label="Długość geograficzna"
                  type="number"
                  step="any"
                  value={item.lng}
                  onChange={(value) => update(index, 'lng', value)}
                />
                <Button
                  isDestructive
                  onClick={() => setAttributes({ locations: locations.filter((_, i) => i !== index) })}
                >
                  Usuń obiekt
                </Button>
              </div>
            ))}
            <Button
              variant="secondary"
              onClick={() =>
                setAttributes({
                  locations: [
                    ...locations,
                    { name: 'Nowy obiekt', address: '', googleMapsUrl: '', lat: 54.6, lng: 18.2 },
                  ],
                })
              }
            >
              Dodaj obiekt
            </Button>
          </PanelBody>
        </InspectorControls>
        <div {...useBlockProps({ className: 'blekitni-live-preview' })}>
          <ServerSideRender block={mapMetadata.name} attributes={attributes} />
        </div>
      </>
    );
  },
  save: () => null,
});
for (const [metadata, options, description] of [
  [
    listMetadata,
    [
      { label: 'Drużyny', value: 'teams' },
      { label: 'Trenerzy', value: 'trainers' },
    ],
    'Lista aktualizuje się po zmianie wpisów w menu Drużyny lub Trenerzy.',
  ],
])
  registerBlockType(metadata, {
    edit: ({ attributes, setAttributes }) => (
      <>
        <InspectorControls>
          <PanelBody title="Rodzaj modułu">
            <SelectControl
              label="Wyświetlana zawartość"
              value={attributes.kind}
              options={options}
              onChange={(kind) => setAttributes({ kind })}
            />
          </PanelBody>
        </InspectorControls>
        <div {...useBlockProps({ className: 'blekitni-live-preview' })}>
          <SelectControl
            label="Wyświetlana zawartość"
            value={attributes.kind}
            options={options}
            onChange={(kind) => setAttributes({ kind })}
          />
          <ServerSideRender block={metadata.name} attributes={attributes} />
        </div>
      </>
    ),
    save: () => null,
  });

registerBlockType(teamMetadata, {
  edit: ({ attributes }) => {
    const id = useSelect((select) => select('core/editor').getCurrentPostId(), []);
    return (
      <div {...useBlockProps({ className: 'blekitni-live-preview' })}>
        <ServerSideRender
          block={teamMetadata.name}
          attributes={{ ...attributes, teamId: id }}
          urlQueryArgs={{ post_id: id }}
        />
      </div>
    );
  },
  save: () => null,
});
addFilter('editor.BlockEdit', 'blekitni/shortcode-preview', (BlockEdit) => (props) => {
  const text = props.attributes?.text || '';
  const supported = [
    '[harmonogram_treningow]',
    '[lista_trenerow]',
    '[lista_druzyn]',
    '[blekitni_catalogue]',
    '[blekitni_cookie_settings]',
  ];
  return (
    <>
      <BlockEdit {...props} />
      {props.name === 'core/shortcode' && supported.includes(text.trim()) && (
        <div className="blekitni-live-preview">
          <ServerSideRender block="blekitni/shortcode-preview" attributes={{ text: text.trim() }} />
        </div>
      )}
    </>
  );
});

function PageSettings() {
  const { meta, type, id } = useSelect(
    (select) => ({
      id: select('core/editor').getCurrentPostId(),
      meta: select('core/editor').getEditedPostAttribute('meta') || {},
      type: select('core/editor').getCurrentPostType(),
    }),
    [],
  );
  const { editPost } = useDispatch('core/editor');
  if (type === 'druzyny')
    return (
      <PluginDocumentSettingPanel name="blekitni-squad" title="Zdjęcie i skład drużyny">
        <p>
          Zdjęcie zespołu ustaw jako obrazek wyróżniający. Poniżej wpisz podpis, np. „Górny rząd od lewej…” i
          nazwiska zawodników.
        </p>
        <TextareaControl
          label="Zawodnicy na zdjęciu / skład"
          value={meta._blekitni_team_players || ''}
          onChange={(value) => editPost({ meta: { ...meta, _blekitni_team_players: value } })}
        />
      </PluginDocumentSettingPanel>
    );
  if (type !== 'page') return null;
  if (Number(id) === Number(window.blekitniHeroSettings?.frontPageId))
    return (
      <PluginDocumentSettingPanel name="blekitni-page" title="Błękitni - strona główna">
        <p>
          Nagłówek strony głównej zmienisz bezpośrednio w bloku Hero. Zaznacz go, aby edytować tekst, obrazy i
          przyciski.
        </p>
      </PluginDocumentSettingPanel>
    );
  const update = (key, value) => editPost({ meta: { ...meta, [key]: value } });
  return (
    <PluginDocumentSettingPanel name="blekitni-page" title="Błękitni - nagłówek strony">
      <p>
        Na stronach informacyjnych tło ustawisz przez „Obrazek wyróżniający”. Puste pola zachowują domyślne
        teksty.
      </p>
      <TextControl
        label="Tytuł nagłówka (opcjonalny)"
        value={meta._blekitni_heading || ''}
        onChange={(v) => update('_blekitni_heading', v)}
      />
      <TextControl
        label="Tekst nad tytułem"
        value={meta._blekitni_badge || ''}
        onChange={(v) => update('_blekitni_badge', v)}
      />
      <TextControl
        label="Opis pod tytułem"
        value={meta._blekitni_lead || ''}
        onChange={(v) => update('_blekitni_lead', v)}
      />
      <ToggleControl
        label="Ukryj automatyczny nagłówek"
        checked={!!meta._blekitni_hide_banner}
        onChange={(v) => update('_blekitni_hide_banner', v)}
      />
    </PluginDocumentSettingPanel>
  );
}
registerPlugin('blekitni-page-settings', { render: PageSettings });

domReady(() =>
  registerBlockVariation('core/group', {
    name: 'blekitni-stats',
    title: 'Błękitni - Liczniki',
    category: 'blekitni',
    icon: 'chart-bar',
    description: 'Edytuj liczby i podpisy bezpośrednio w treści. Karty możesz powielać.',
    attributes: { className: 'blekitni-stats', metadata: { name: 'Akademia w liczbach' } },
    innerBlocks: [
      heading('Akademia Błękitnych w liczbach'),
      [
        'core/group',
        { className: 'blekitni-stats-grid' },
        [
          [350, 'zawodników'],
          [400, 'absolwentów'],
          [22, 'licencjonowanych trenerów'],
          [13, 'lat istnienia'],
        ].map(([number, label]) => [
          'core/group',
          { className: 'blekitni-stat' },
          [
            ['core/paragraph', { className: 'blekitni-stat-number', content: String(number) }],
            paragraph(label),
          ],
        ]),
      ],
    ],
    scope: ['inserter'],
    isActive: (attrs) => attrs.className?.split(' ').includes('blekitni-stats'),
  }),
);
