// WooCommerce templates used by the classic variation form, without eval.
(() => {
  const original = window.wp?.template;
  if (!original) return;

  window.wp.template = function (id) {
    if (id !== 'variation-template' && id !== 'unavailable-variation-template') {
      return original.apply(this, arguments);
    }

    return ({ variation = {} }) => {
      const source = document.getElementById('tmpl-' + id)?.textContent || '';
      return source.replace(/{{{\s*data\.variation\.(variation_description|price_html|availability_html)\s*}}}/g,
        (_, field) => variation[field] || '');
    };
  };
})();
