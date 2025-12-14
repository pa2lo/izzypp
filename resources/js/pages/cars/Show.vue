<script setup>
import { computed, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { formatDate } from '@/utils/helpers';
import { useDeleteForm } from '@/composables/DeleteForm';
import { toast } from '@/utils/toaster';

import BasicLayout from '@/layouts/PageLayout.vue';
import CarForm from './partials/CarForm.vue';
import NoItems from '@/components/NoItems.vue';
import PartForm from '../parts/partials/PartForm.vue';
import TextInput from '@/components/TextInput.vue';

const props = defineProps({
	car: Object,
	parts: Array
});

// refs
let partFormRef = ref(null);
let editCarFormRef = ref(null);

// edit car details form
const form = useForm({
	name: props.car.name,
	registration_number: props.car.registration_number,
	is_registered: props.car.is_registered
});

// parts filter
let filter = ref('');
let filteredParts = computed(() => {
	if (!filter.value) return props.parts;

	const lowerCasedFilter = filter.value.toLowerCase();
	return props.parts.filter(parts => parts.name?.toLowerCase()?.includes(lowerCasedFilter) || parts.serialnumber?.toLowerCase()?.includes(lowerCasedFilter));
})

// part delete
const { deletingIDs: removingPartIDs, deleteItem: deletePart } = useDeleteForm('part');
function destroyPart(id, name) {
	deletePart(id, name, `/parts/${id}`, () => {
		router.reload({ only: ['parts'] });
	});
}

// car delete
let actionsDisabled = ref(false);
function onDeletionFailed(data) {
	console.log(data);
	toast.error("Deletion failed");
	actionsDisabled.value = false;
}
function destroyCar() {
	if (window.confirm(`Are you sure you want to delete this car?`) == true) {
		actionsDisabled.value = true;
		axios.delete(`/cars/${props.car.id}`).then(res => {
			if (res?.data?.success) {
				router.visit('/cars', {
					onSuccess: () => toast.success(`Car "${props.car.name}" has been deleted`)
				});
			} else onDeletionFailed(res);
		}).catch(error => onDeletionFailed(error));
	}
}
</script>

<template>
	<BasicLayout :title="car.name" backLink="/cars" activeRoute="cars">
		<div class="card">
			<h3 class="card-header">Car details</h3>
			<div class="card-body">
				<div class="row align-items-center">
					<div class="col-12 col-md-6 col-xl-4">
						<div>Registration number: <strong>{{ car.registration_number || '-' }}</strong></div>
						<div>Registered: <span class="badge" :class="car.is_registered ? 'bg-success' : 'bg-danger'">{{ car.is_registered ? 'Yes' : 'No' }}</span></div>
					</div>
					<div class="col-12 col-md-6 col-xl-4">
						<div>Created at: <strong>{{ formatDate(car.created_at) }}</strong></div>
						<div>Updated at: <strong>{{ formatDate(car.updated_at) }}</strong></div>
					</div>
					<div class="col-12 col-md-6 col-xl-4 text-xl-end mt-3 mt-xl-0">
						<button class="btn btn-outline-danger" @click="destroyCar()" :disabled="actionsDisabled">Delete car</button> <button class="btn btn-primary" @click="editCarFormRef.showForm()" :disabled="actionsDisabled">Edit car details</button>
					</div>
				</div>
			</div>
			<h3 class="card-header border-top">Car parts</h3>
			<div class="card-body">
				<NoItems v-if="!parts.length" title="Car has no parts yet">
					<template #info>
						<p>Click the <strong>Add new part</strong> button to add a new part to the car.</p>
					</template>
					<button class="btn px-4 btn-primary" @click="partFormRef.showForm()" :disabled="actionsDisabled">Add new part</button>
				</NoItems>
				<div v-else>
					<div class="d-grid gap-2 d-md-flex mb-2">
						<TextInput class="me-md-auto" placeholder="Search part..." icon="search" v-model="filter" />
						<h5 class="mb-0 align-self-center">{{ filteredParts.length }} {{ filteredParts.length == 1 ? 'part' : 'parts' }}</h5>
						<button class="btn btn-primary" @click="partFormRef.showForm()" :disabled="actionsDisabled">Add new part</button>
					</div>
					<NoItems v-if="!filteredParts.length" :title='`No parts with name or serial number \"${filter}\" found`'>
						<button class="btn px-4 btn-outline-primary" @click="filter = ''">Clear filter</button>
					</NoItems>
					<div v-else class="responsive-table">
						<table class="table table-hover">
							<thead>
								<tr>
									<th class="table-nwrrow-col">ID</th>
									<th>Name</th>
									<th>Serial number</th>
									<th>Created at</th>
									<th class="table-nwrrow-col"></th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="part in filteredParts">
									<td>{{ part.id }}</td>
									<td class="position-relative"><a class="stretched-link" href="#" @click.prevent="partFormRef.showForm(part)">{{ part.name }}</a></td>
									<td>{{ part.serialnumber }}</td>
									<td>{{ formatDate(part.created_at) }}</td>
									<td class="p-1">
										<div class="d-flex gap-1">
											<button class="btn btn-outline-primary btn-ico" :disabled="removingPartIDs.includes(part.id) || actionsDisabled" @click.prevent="partFormRef.showForm(part)" title="Edit part">
												<i class="bi bi-pencil"></i>
											</button>
											<button v-if="removingPartIDs.includes(part.id)" class="btn btn-danger btn-ico" disabled>
												<span class="spinner-border" role="status" aria-hidden="true"></span>
											</button>
											<button v-else type="button" class="btn btn-danger btn-ico" :disabled="actionsDisabled" @click="destroyPart(part.id, part.name)" title="Delete part">
												<i class="bi bi-trash"></i>
											</button>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<CarForm ref="editCarFormRef" :form :carId="car.id" />
		<PartForm ref="partFormRef" :carId="car.id" />
	</BasicLayout>
</template>