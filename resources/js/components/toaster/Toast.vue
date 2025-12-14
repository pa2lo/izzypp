<script setup>
import { onMounted } from 'vue';
import { destroyToast } from '@/utils/toaster';

const props = defineProps({
	id: String,
	type: String,
	title: String,
	message: String,
	timeout: {
		type: Number,
		default: 7000
	},
	onClick: Function
});

let toastTimeout;

onMounted(() => {
	if (props.timeout > 0) toastTimeout = setTimeout(closeToast, props.timeout);
});

function handleClick() {
	if (!props.onClick) return;
	props.onClick();
	closeToast();
}

function closeToast() {
	if (toastTimeout) clearTimeout(toastTimeout);
	destroyToast(props.id);
}

// maps
const classesMap = {
	info: 'bg-secondary text-white',
	success: 'bg-success text-white',
	error: 'bg-danger text-white',
	warning: 'bg-warning text-dark'
};
const iconMap = {
	info: 'bi-info-circle',
	success: 'bi-check-circle',
	error: 'bi-x-circle',
	warning: 'bi-exclamation-circle'
};
</script>

<template>
	<div class="iz-toast rounded-2 d-flex align-items-center lh-sm" :class="[classesMap[type], {isClickable: onClick}]" @click.prevent="handleClick">
		<i class="bi iz-toast-icon lh-1" :class="iconMap[type]"></i>
		<div class="iz-toast-text">
			<div class="iz-toast-text-title" v-html="title"></div>
			<div v-if="message" class="iz-toast-text-message" v-html="message"></div>
		</div>
		<button type="button" class="iz-toast-close d-flex align-items-center justify-content-center" @click.stop="closeToast">
			<i class="bi bi-x-lg"></i>
		</button>
	</div>
</template>