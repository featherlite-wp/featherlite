/**
 * Format a number with a fixed number of decimals and custom separators.
 * Shared by the editor preview and the front-end animation.
 *
 * @param {number} value        Number to format.
 * @param {number} decimals     Digits after the decimal point.
 * @param {string} separator    Thousands separator ('' for none).
 * @param {string} decimalPoint Decimal point character.
 * @return {string} Formatted number.
 */
export default function formatNumber( value, decimals, separator, decimalPoint ) {
	const fixed = Math.abs( value ).toFixed( Math.max( 0, decimals ) );
	const [ whole, fraction ] = fixed.split( '.' );
	const grouped = whole.replace( /\B(?=(\d{3})+(?!\d))/g, separator );
	const sign = value < 0 ? '-' : '';

	return sign + grouped + ( fraction ? decimalPoint + fraction : '' );
}
