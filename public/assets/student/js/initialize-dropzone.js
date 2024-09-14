function initializeDropzone(selector, initCallback) {
    new Dropzone(selector, {
        dictDefaultMessage: `
        <div class="text-primary">
            <h3 class="mb-0 text-primary"><i class="bx bx-lg bx-cloud-upload"></i></h3>
            <p class="mb-0">Drop your files here or click to upload</p>
        </div>
    `,
        addRemoveLinks: true,
        dictRemoveFile: `<button class="btn btn-danger btn-sm rounded-pill mt-1 w-100 cursor-pointer">Remove</button>`,
        dictCancelUpload: `<button class="btn btn-danger btn-sm rounded-pill mt-1 w-100 cursor-pointer">Cancel Upload</button>`,

        init: function () {
            // Menjalankan callback init jika diberikan
            if (typeof initCallback === "function") {
                initCallback.call(this);
            }
        },
    });
}
