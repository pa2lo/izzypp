<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
	icon: String,
	title: String,
	link: String
});
</script>

<template>
	<div class="col-6 col-md-4 col-lg-3">
		<Link :href="link" class="card text-decoration-none p-3 flex-row align-items-center lh-1 home-card-link">
			<i class="bi fs-3" :class="`bi-${icon}`"></i>
			<span class="ms-2">{{ title }}</span>
		</Link>
	</div>
</template>