<script setup>
import { computed, ref } from 'vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { formatDate } from '@/utils/helpers';
import { useDeleteForm } from '@/composables/DeleteForm';

import BasicLayout from '@/layouts/PageLayout.vue';
import TextInput from '@/components/TextInput.vue';
import CarForm from './partials/CarForm.vue';
import NoItems from '@/components/NoItems.vue';

const props = defineProps({
	cars: Array
});

// add car form
let addCarFormRef = ref(null);
const form = useForm({
	name: '',
	registration_number: '',
	is_registered: false
});

// cars list filter
let filter = ref('');
const filteredCars = computed(() => {
	if (!filter.value) return props.cars;

	const lowerCasedFilter = filter.value.toLowerCase();
	return props.cars.filter(car => car.name?.toLowerCase()?.includes(lowerCasedFilter) || car.registration_number?.toLowerCase()?.includes(lowerCasedFilter));
});

// car delete
const { deletingIDs: removingIDs, deleteItem: deleteCar } = useDeleteForm('car');
function destroyCar(id, name) {
	deleteCar(id, name, `/cars/${id}`, () => {
		router.reload({ only: ['cars'] });
	});
}
</script>

<template>
	<BasicLayout title="Cars" activeRoute="cars">
		<NoItems v-if="!cars.length" card title="No cars yet">
			<template #info>
				<p>Click the <strong>Add new car</strong> button to add a new car.</p>
			</template>
			<button class="btn px-4 btn-primary" @click="addCarFormRef.showForm()">Add new car</button>
		</NoItems>
		<div v-else>
			<div class="d-grid gap-2 d-md-flex mb-3">
				<TextInput class="me-md-auto" placeholder="Search..." icon="search" v-model="filter" />
				<h5 class="mb-0 align-self-center">{{ filteredCars.length }} {{ filteredCars.length == 1 ? 'car' : 'cars' }}</h5>
				<button class="btn btn-primary" @click="addCarFormRef.showForm()">Add new car</button>
			</div>
			<NoItems v-if="!filteredCars.length" card :title='`No cars with name or registration number \"${filter}\" found`'>
				<button class="btn px-4 btn-outline-primary" @click="filter = ''">Clear filter</button>
			</NoItems>
			<div v-else class="table-responsive">
				<table class="table table-hover">
					<thead>
						<tr>
							<th class="table-nwrrow-col">ID</th>
							<th>Name</th>
							<th>Registration number</th>
							<th>Registered</th>
							<th>Parts</th>
							<th>Created at</th>
							<th class="table-nwrrow-col"></th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="car in filteredCars">
							<td>{{ car.id }}</td>
							<td class="position-relative"><Link class="stretched-link" :href="removingIDs.includes(car.id) ? '#' : `/cars/${car.id}`">{{ car.name }}</Link></td>
							<td>{{ car.registration_number || '-' }}</td>
							<td><span class="badge" :class="car.is_registered ? 'bg-success' : 'bg-danger'">{{ car.is_registered ? 'Yes' : 'No' }}</span></td>
							<td>{{ car.parts_count }}</td>
							<td>{{ formatDate(car.created_at) }}</td>
							<td class="p-1">
								<div class="d-flex gap-1">
									<Link :href="removingIDs.includes(car.id) ? '#' : `/cars/${car.id}`" class="btn btn-outline-primary btn-ico" title="Edit car">
										<i class="bi bi-chevron-right"></i>
									</Link>
									<button v-if="removingIDs.includes(car.id)" class="btn btn-danger btn-ico" disabled>
										<span class="spinner-border" role="status" aria-hidden="true"></span>
									</button>
									<button v-else type="button" class="btn btn-danger btn-ico" @click="destroyCar(car.id, car.name)" title="Delete car">
										<i class="bi bi-trash"></i>
									</button>
								</div>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<CarForm ref="addCarFormRef" :form />
	</BasicLayout>
</template>