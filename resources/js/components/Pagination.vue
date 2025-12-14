<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
	links: Array
});
</script>

<template>
	<nav aria-label="Pagination">
		<ul class="pagination">
			<template v-for="link in links">
				<li v-if="link.url" class="page-item" :class="{active: link.active}">
					<Link v-if="!link.active" :href="link.url" class="page-link" v-html="link.label" />
					<span v-else class="page-link">{{ link.label }}</span>
				</li>
			</template>
		</ul>
	</nav>
</template>