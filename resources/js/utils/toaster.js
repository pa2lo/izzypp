import { ref, h, render } from "vue";
import Toaster from "@/components/toaster/Toaster.vue";

export const toastStore = ref([]);

let toasterMounted = false;

function mountToaster() {
	const toasterCont = Object.assign(document.createElement('div'), { className: 'toaster' });

	render(h(Toaster, {toastStore: toastStore.value}), document.body.appendChild(toasterCont));
	toasterMounted = true;
}

function showToast(title, type, options = {}) {
	if (!toasterMounted) mountToaster();

	toastStore.value.push({
		id: `toast-${crypto.randomUUID()}`,
		type,
		title,
		...options
	});
}

export const toast = {
	info: (title, options) => showToast(title, 'info', options),
	success: (title, options) => showToast(title, 'success', options),
	error: (title, options) => showToast(title, 'error', options),
	warning: (title, options) => showToast(title, 'warning', options)
};

export function destroyToast(id) {
	let index = toastStore.value.findIndex(item => item.id == id);
	if (index > -1) toastStore.value.splice(index, 1);
}