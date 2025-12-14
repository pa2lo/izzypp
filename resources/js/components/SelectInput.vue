<script setup>
import { useId } from 'vue';

const model = defineModel();

const props = defineProps({
	label: String,
	required: Boolean,
	disabled: Boolean,
	error: String,
	options: Array,
	allowEmpty: Boolean,
	placeholder: {
		type: String,
		default: 'Select...'
	}
});

const id = useId();
</script>

<template>
	<div class="form-field-wrapper">
		<label v-if="label" class="form-label" :for="id">{{ label }}</label>
		<select class="form-select" :class="{ 'is-invalid': error }" :id :disabled :required v-model="model">
			<option value="" :disabled="!allowEmpty">{{ placeholder }}</option>
			<option v-for="option in options" :value="option.val">{{ option.title }}</option>
		</select>
		<div v-if="error" class="invalid-feedback">{{ error }}</div>
	</div>
</template>