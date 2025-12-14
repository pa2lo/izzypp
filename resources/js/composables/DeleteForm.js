import { ref } from "vue";
import { toast } from "@/utils/toaster";

export function useDeleteForm(itemWord) {
	let deletingIDs = ref([]);
	const capitalizedItemWord = itemWord[0].toUpperCase() + itemWord.slice(1);

	function onDeletionFailed(id, data) {
		console.log(data);
		toast.error("Deletion failed");

		const index = deletingIDs.value.indexOf(id);
		if (index > -1) deletingIDs.value.splice(index, 1);
	}

	function deleteItem(id, name, url, callback) {
		if (!id || !name || !url) return;

		if (window.confirm(`Are you sure you want to delete the ${itemWord} "${name}"`) == true) {
			deletingIDs.value.push(id);

			axios.delete(url)
			.then(res => {
				if (res?.data?.success) {
					toast.success(`${capitalizedItemWord} "${name}" has been deleted`);
					if (callback) callback?.(res)
				} else onDeletionFailed(id, res);
			})
			.catch(error => {
				onDeletionFailed(id, error);
			});
		}
	}

	return { deletingIDs, deleteItem };
}