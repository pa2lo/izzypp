<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { formatDate } from '@/utils/helpers';
import { toast } from '@/utils/toaster';

import BasicModal from '@/components/BasicModal.vue';
import TextInput from '@/components/TextInput.vue';
import SelectInput from '@/components/SelectInput.vue';

const props = defineProps({
	cars: Array,
	carId: Number,
	only: {
		type: Array,
		default: ['parts']
	}
});

// refs
let partFormModal = ref(null);
let partData = ref(null)

// form
let formType = ref('new');
let form = useForm({
	car_id: props.carId || '',
	name: '',
	serialnumber: ''
});
const formSubmitOptions = {
	onSuccess: (e) => {
		partFormModal.value?.closeModal();
		toast.success(formType.value == 'new' ? 'Part created successfully' : 'Part updated successfully');
		form.reset();
	},
	only: props.only
};

// actions
function showForm(data) {
	formType.value = data ? 'edit' : 'new';

	form.reset();
	form.clearErrors();

	if (data) {
		partData.value = data;
		['car_id', 'name', 'serialnumber'].forEach(key => {
			if (data[key]) form[key] = data[key];
		});
	}

	partFormModal.value.showModal();
}

function submitPartForm() {
	return formType.value == 'new' ? submitNewForm() : submitEditForm();
}
function submitNewForm() {
	form.post('/parts', formSubmitOptions);
}
function submitEditForm() {
	if (!partData.value?.id) return;

	form.patch(`/parts/${partData.value.id}`, formSubmitOptions);
}

// exposes
defineExpose({ showForm });
</script>

<template>
	<BasicModal ref="partFormModal" width="narrow" :title="formType == 'new' ? 'New part' : 'Edit part'" as="form" @submit.prevent="submitPartForm">
		<div v-if="form.errors.custom" class="alert alert-danger" role="alert">
			{{ form.errors.custom }}
		</div>
		<SelectInput v-if="cars" label="Belongs to car" placeholder="Select car..." :options="cars" v-model="form.car_id" :error="form.errors.car_id" required />
		<TextInput label="Part name" placeholder="car part xyz" v-model="form.name" :error="form.errors.name" required />
		<TextInput label="Serial number" placeholder="123456789XYZ" v-model="form.serialnumber" :error="form.errors.serialnumber" required />
		<div v-if="formType == 'edit' && (partData.created_at || partData.updated_at)" class="mt-3">
			<div v-if="partData.created_at">Created at: <strong>{{ formatDate(partData.created_at) }}</strong></div>
			<div v-if="partData.updated_at">Updated at: <strong>{{ formatDate(partData.updated_at) }}</strong></div>
		</div>
		<template #buttons>
			<button class="btn btn-primary" type="submit" :disabled="form.processing">
				<span v-if="form.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
				Save part
			</button>
		</template>
	</BasicModal>
</template>