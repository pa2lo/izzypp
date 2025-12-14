<script setup lang="ts">
import BasicLayout from '@/layouts/PageLayout.vue';
import HomeLink from '@/components/HomeLink.vue';
</script>

<template>
	<BasicLayout title="Home">
		<div class="row g-3">
			<HomeLink link="/cars" icon="car-front" title="Cars" />
			<HomeLink link="/parts" icon="boxes" title="Parts" />
		</div>
	</BasicLayout>
</template>
