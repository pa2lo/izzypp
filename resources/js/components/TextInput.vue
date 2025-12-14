<script setup>
import { useId } from 'vue';

const model = defineModel();

const props = defineProps({
	label: String,
	type: {
		type: String,
		default: 'text'
	},
	placeholder: String,
	autocomplete: String,
	required: Boolean,
	disabled: Boolean,
	readonly: Boolean,
	autofocus: Boolean,
	error: String,
	icon: String
});

const id = useId();
</script>

<template>
	<div class="form-field-wrapper">
		<label v-if="label" class="form-label" :for="id">{{ label }}</label>
		<div class="input-group" :class="{ 'is-invalid': error }">
			<i v-if="icon" class="bi form-input-icon" :class="`bi-${icon}`"></i>
			<input
				class="form-control"
				:class="{
					'is-invalid': error
				}"
				:type
				:id
				:placeholder
				:autocomplete
				:required
				:disabled
				:readonly
				v-model="model"
				:autofocus
			/>
		</div>
		<div v-if="$slots.default" class="form-text"><slot /></div>
		<div v-if="error" class="invalid-feedback">{{ error }}</div>
	</div>
</template>