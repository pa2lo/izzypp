<script setup>
import { ref } from 'vue';
import { toast } from '@/utils/toaster';

import BasicModal from '@/components/BasicModal.vue';
import TextInput from '@/components/TextInput.vue';
import SwitchInput from '@/components/SwitchInput.vue';

const props = defineProps({
	form: Object,
	carId: Number
});

// refs
let carFormModal = ref(null);

// actions
function showForm() {
	props.form.reset();
	props.form.clearErrors();
	carFormModal.value.showModal();
}

function submitCarForm() {
	props.form.clearErrors();
	if (props.carId) {
		props.form.patch(`/cars/${props.carId}`, {
			onSuccess: () => {
				carFormModal.value?.closeModal();
				toast.success('Car updated successfully');
			}
		});
	} else {
		props.form.post('/cars', {
			onSuccess: () => {
				carFormModal.value?.closeModal();
				toast.success('Car created successfully');
			}
		});
	}
}

// exposes
defineExpose({ showForm });
</script>

<template>
	<BasicModal ref="carFormModal" width="narrow" :title="carId ? 'Edit car' : 'Add car'" as="form" @submit.prevent="submitCarForm">
		<div v-if="form.errors.custom" class="alert alert-danger" role="alert">
			{{ form.errors.custom }}
		</div>
		<TextInput label="Car name" placeholder="Škoda Favorit 1991" v-model="form.name" :error="form.errors.name" autofocus required />
		<TextInput label="Registration number" placeholder="AA-123AA" v-model="form.registration_number" :error="form.errors.registration_number" :required="form.is_registered == true" />
		<SwitchInput label="Registered car" v-model="form.is_registered" />
		<template #buttons>
			<button class="btn btn-primary" type="submit" :disabled="form.processing">
				<span v-if="form.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
				Save car
			</button>
		</template>
	</BasicModal>
</template>