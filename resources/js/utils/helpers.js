export function formatDate(date) {
	return new Date(date).toLocaleString('sk', {
		dateStyle: 'medium',
		timeStyle: 'short'
	});
}