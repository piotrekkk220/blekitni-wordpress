import { createBlock } from "@wordpress/blocks";
import { dispatch, select, subscribe } from "@wordpress/data";
import domReady from "@wordpress/dom-ready";

domReady(() => {
  const frontPageId = Number(window.blekitniHeroSettings?.frontPageId);
  let inserted = false;
  const unsubscribe = subscribe(() => {
    if (inserted || !frontPageId) {
      return;
    }
    const editor = select("core/editor");
    const blockEditor = select("core/block-editor");
    if (
      !editor ||
      !blockEditor ||
      Number(editor.getCurrentPostId()) !== frontPageId
    ) {
      return;
    }
    if (blockEditor.getBlockCount() !== 0) {
      unsubscribe();
      return;
    }
    inserted = true;
    dispatch("core/block-editor").insertBlocks(createBlock("blekitni/hero"));
    unsubscribe();
  });
});
