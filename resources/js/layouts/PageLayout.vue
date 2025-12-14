<script setup>
import { Link, Head } from '@inertiajs/vue3';

const props = defineProps({
	title: String,
	activeRoute: String,
	backLink: String
});
</script>

<template>
	<Head :title />
	<div class="bg-white mb-4">
		<header class="container d-flex flex-wrap justify-content-center py-3">
			<a class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-dark text-decoration-none fs-3 lh-1 fw-bold" href="/">Logo</a>
			<ul class="col-12 col-md-auto justify-content-center nav nav-pills">
				<li class="nav-item"><Link href="/" class="nav-link" :class="{active: !activeRoute}">Home</Link></li>
				<li class="nav-item"><Link href="/cars" class="nav-link" :class="{active: activeRoute == 'cars'}">Cars</Link></li>
				<li class="nav-item"><Link href="/parts" class="nav-link" :class="{active: activeRoute == 'parts'}">Parts</Link></li>
			</ul>
		</header>
	</div>
	<main class="container mb-4">
		<div class="d-flex gap-2 mb-3">
			<Link v-if="backLink" class="btn-back fs-1" :href="backLink"><i class="bi bi-arrow-left-short"></i></Link>
			<h1 class="mb-0">{{ title }}</h1>
		</div>
		<slot />
	</main>
</template>