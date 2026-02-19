document.addEventListener('DOMContentLoaded', function () {

    window.confirmDeleteGlobal = function (config) {

        Swal.fire({
            title: config.title || 'Are you sure?',
            text: config.text || 'This record will be deleted!',
            icon: config.icon || 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // 🔥 IMPORTANT: call Livewire method directly
                Livewire.find(config.componentId)
                    .call(config.method, config.id);
            }
        });

    }

});
