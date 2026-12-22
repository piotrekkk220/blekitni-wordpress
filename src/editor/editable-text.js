import { RichText } from '@wordpress/block-editor';
import { decodeEntities } from '@wordpress/html-entities';

// Store plain text so frontend escaping and existing block attributes stay compatible.
export default function EditableText({ value, onChange, ...props }) {
  return (
    <RichText
      {...props}
      allowedFormats={[]}
      value={(value || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/\n/g, '<br>')}
      onChange={(html) =>
        onChange(decodeEntities(html.replace(/<br\s*\/?\s*>/gi, '\n').replace(/<[^>]*>/g, '')))
      }
    />
  );
}
