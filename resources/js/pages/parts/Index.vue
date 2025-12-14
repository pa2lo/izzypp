<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatDate } from '@/utils/helpers';
import { useDeleteForm } from '@/composables/DeleteForm';

import BasicLayout from '@/layouts/PageLayout.vue';
import TextInput from '@/components/TextInput.vue';
import SelectInput from '@/components/SelectInput.vue';
import NoItems from '@/components/NoItems.vue';
import PartForm from './partials/PartForm.vue';
import Pagination from '@/components/Pagination.vue';

const props = defineProps({
	parts: Object,
	filters: Object,
	cars: Array
});

// refs
let partFormRef = ref(null);

// computed lists
const carsOptions = computed(() => {
	return props.cars?.reduce((acc, car) => {
		let title = car.name
		if (car.registration_number) title += ` - ${car.registration_number}`
		acc.push({
			val: car.id,
			title
		});
		return acc;
	}, []);
});
const carsMap = computed(() => {
	return props.cars.reduce((acc, car) => {
		acc[car.id] = car;
		return acc;
	}, {});
});

// filter
let isLoading = ref(false);
let filterValues = ref({
	search: props.filters?.search || '',
	car_id: props.filters?.car_id || ''
});
let searchDebounce = null;

const hasActiveFilter = computed(() => {
	return Object.values(props.filters).some(v => v != '');
});

function resetFilter() {
	Object.keys(filterValues.value).forEach(key => {
		filterValues.value[key] = '';
	});
	setFilter();
}
function onSearchInput() {
	clearInterval(searchDebounce);
	searchDebounce = setTimeout(() => {
		setFilter();
	}, 500);
}
function setFilter() {
	let params = Object.entries(filterValues.value).reduce((acc, [key, val]) => {
		if (val != '') acc[key] = val
		return acc
	}, {});
	router.get('/parts', params, {
		only: ['parts', 'filters'],
		preserveState: true,
		preserveScroll: true,
		onStart: () => isLoading.value = true,
		onFinish: () => isLoading.value = false
	});
}

// part delete
const { deletingIDs: removingIDs, deleteItem: deletePart } = useDeleteForm('part');
function destroyPart(id, name) {
	deletePart(id, name, `/parts/${id}`, () => {
		router.reload({ only: ['parts'] });
	});
}
</script>

<template>
	<BasicLayout title="Parts" activeRoute="parts">
		<NoItems v-if="!parts.total && !hasActiveFilter" card title="No parts yet">
			<template #info>
				<p>Click the <strong>Add new part</strong> button to add a new part.</p>
			</template>
			<button class="btn px-4 btn-primary" @click="partFormRef.showForm()">Add new part</button>
		</NoItems>
		<div v-else>
			<div class="d-grid gap-2 d-md-flex mb-3">
				<TextInput placeholder="Search..." icon="search" v-model="filterValues.search" @input="onSearchInput" :readonly="isLoading" />
				<SelectInput class="mt-0 me-md-auto" allowEmpty placeholder="Belongs to any car" :options="carsOptions" v-model="filterValues.car_id" @change="setFilter" :disabled="isLoading" />
				<h5 class="mb-0 align-self-center">{{ parts.total }} {{ parts.total == 1 ? 'part' : 'parts' }}</h5>
				<button class="btn btn-primary" @click="partFormRef.showForm()">Add new part</button>
			</div>
			<NoItems v-if="!parts.data.length" card :title='`No parts found`'>
				<button class="btn px-4 btn-outline-primary" @click="resetFilter">Clear filter</button>
			</NoItems>
			<div v-else class="position-relative iz-loader-outer">
				<div class="table-responsive">
					<table class="table table-hover">
						<thead>
							<tr>
								<th class="table-nwrrow-col">ID</th>
								<th>Name</th>
								<th>Serial number</th>
								<th>Car</th>
								<th>Created at</th>
								<th class="table-nwrrow-col"></th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="part in parts.data">
								<td>{{ part.id }}</td>
								<td class="position-relative"><a class="stretched-link" href="#" @click.prevent="partFormRef.showForm(part)">{{ part.name }}</a></td>
								<td>{{ part.serialnumber }}</td>
								<td class="position-relative"><Link class="stretched-link" :href="`/cars/${part.car_id}`">{{ carsMap[part.car_id]?.name }}</Link></td>
								<td>{{ formatDate(part.created_at) }}</td>
								<td class="p-1">
									<div class="d-flex gap-1">
										<button class="btn btn-outline-primary btn-ico" :disabled="removingIDs.includes(part.id)" @click.prevent="partFormRef.showForm(part)" title="Edit part">
											<i class="bi bi-pencil"></i>
										</button>
										<button v-if="removingIDs.includes(part.id)" class="btn btn-danger btn-ico" disabled>
											<span class="spinner-border" role="status" aria-hidden="true"></span>
										</button>
										<button v-else type="button" class="btn btn-danger btn-ico" @click="destroyPart(part.id, part.name)" title="Delete part">
											<i class="bi bi-trash"></i>
										</button>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<Pagination v-if="parts.links && parts.last_page > 1" :links="parts.links" />
				<div v-if="isLoading" class="iz-loader">
					<span class="spinner-border" role="status" aria-hidden="true"></span>
					<span class="visually-hidden">Loading...</span>
				</div>
			</div>
		</div>
		<PartForm ref="partFormRef" :cars="carsOptions" :only="['parts', 'filters']" />
	</BasicLayout>
</template>