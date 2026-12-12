import { __ } from '@wordpress/i18n';

// Keep in step with render.php.
export const NETWORKS = {
	facebook: { label: 'Facebook', color: '#1877f2' },
	x: { label: 'X', color: '#000000' },
	linkedin: { label: 'LinkedIn', color: '#0a66c2' },
	whatsapp: { label: 'WhatsApp', color: '#25d366' },
	telegram: { label: 'Telegram', color: '#229ed9' },
	pinterest: { label: 'Pinterest', color: '#e60023' },
	reddit: { label: 'Reddit', color: '#ff4500' },
	bluesky: { label: 'Bluesky', color: '#1185fe' },
	threads: { label: 'Threads', color: '#000000' },
	email: { label: __( 'Email', 'featherlite-blocks' ), color: '#4b5361' },
	copy: { label: __( 'Copy link', 'featherlite-blocks' ), color: '#4b5361' },
	native: { label: __( 'More options', 'featherlite-blocks' ), color: '#4b5361' },
};
