<script setup>
import { ref, useId } from 'vue';

defineOptions({
	inheritAttrs: false
});

const props = defineProps({
	title: String,
	as: {
		type: String,
		default: 'div'
	},
	width: {
		type: String,
		default: 'normal'
	}
});

const id = useId();

let dialogEl = ref(null);
let modalOpened = ref(false);

function showModal() {
	dialogEl.value.showModal();
}
function closeModal(e) {
	dialogEl.value.close();
}
function toogleModalClass(e) {
	modalOpened.value = e.newState == 'open';
}
defineExpose({ showModal, closeModal });
</script>

<template>
	<dialog ref="dialogEl" :id class="dialog modal" :class="[`modal-${width}`, {'d-block': modalOpened}]" @mousedown.self="closeModal" closedBy="closerequest" @toggle="toogleModalClass">
		<component :is="as" class="modal-dialog" v-bind="$attrs">
			<div class="modal-content">
				<div class="modal-header">
					<h5 v-if="title" class="modal-title">{{ title }}</h5>
					<button type="button" class="btn-close" command="close" :commandfor="id"></button>
				</div>
				<div class="modal-body">
					<slot />
				</div>
				<div v-if="$slots.buttons" class="modal-footer">
					<slot name='buttons' />
				</div>
			</div>
		</component>
	</dialog>
</template>