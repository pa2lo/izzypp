<script setup>
import { computed } from 'vue';

const props = defineProps({
	card: Boolean,
	title: String
});

const containerClasses = computed(() => {
	return props.card ? 'card py-4 px-3' : 'py-2';
});
</script>

<template>
	<div class="text-center" :class="containerClasses">
		<i class="bi bi-ban empty-icon text-secondary lh-1"></i>
		<h3 class="mt-2 lh-1" :class="{'mb-3': !$slots.info && $slots.default}">{{ title }}</h3>
		<div v-if="$slots.info" class="lh-sm">
			<slot name="info" />
		</div>
		<p v-if="$slots.default" class="mb-0">
			<slot />
		</p>
	</div>
</template>