<script setup>
import { useId } from 'vue';

const model = defineModel();

const props = defineProps({
	label: String,
	disabled: Boolean
});

const id = useId();
</script>

<template>
	<div class="form-field-wrapper form-check form-switch">
		<input class="form-check-input" type="checkbox" :id v-model="model" :disabled>
		<label class="form-check-label" :for="id">{{ label }}</label>
	</div>
</template>