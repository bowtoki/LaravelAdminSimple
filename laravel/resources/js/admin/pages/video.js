$(document).ready(function() {
    //Create and Update//
    $('#video-input').on('change', function (e) {
        const file = e.target.files[0];
        if (!file || !file.type.startsWith('video/')) {
            toastr.error('Please select a valid video file!');
            return;
        }

        const maxSizeBytes = maxVideoSize * 1024;
        if(file.size > maxSizeBytes) {
            toastr.error('Please select a video file smaller than ' + (maxVideoSize / 1024) + 'MB');
            return;
        }

        const videoURL = URL.createObjectURL(file);
        $('#video-preview')
            .attr('src', videoURL)
            .show()[0]
            .load();
        $('input[name=old_video]').val('');
    });

    $('.upload-thumbs').on('click', function() {
        $('#thumbnail-input').trigger('click');
    })

    $('.upload-video').on('click', function() {
        $('#video-input').trigger('click');
    })

    function initSortable(dropzoneElement, dropzone) {
        if (!dropzoneElement) return;

        if (dropzone.sortableInstance) {
            dropzone.sortableInstance.destroy();
        }
        dropzone.sortableInstance = Sortable.create(dropzoneElement, {
            draggable: ".dz-preview",
            animation: 150,
            onEnd: function () {
                const dt = new DataTransfer();
                $(dropzoneElement).find('.dz-preview').each(function () {
                    const name = $(this).find('.dz-filename > span').text();
                    const file = dropzone.files.find(f => f.name === name);
                    if (file) {
                        dt.items.add(file);
                    }
                });
                $('#thumbnail-input')[0].files = dt.files;
            }
        });
    }

    var myDropzone = new Dropzone("#kt_dropzonejs_thumbnails", {
        url: "/fake-url",
        paramName: "thumbnails",
        autoProcessQueue: false,
        uploadMultiple: true,
        addRemoveLinks: true,
        acceptedFiles: 'image/*',
        init: function () {
            const dropzone = this;
            const container = dropzone.previewsContainer || $(dropzone.element).find('.dz-preview').parent()[0];

            if (typeof existingThumbnails !== 'undefined' && existingThumbnails.length > 0) {
                existingThumbnails.forEach(function (file) {
                    let mockFile = { name: file.name, size: file.size, id: file.id};
                    dropzone.emit("addedfile", mockFile);
                    dropzone.emit("thumbnail", mockFile, file.url);
                    dropzone.emit("complete", mockFile);
                    dropzone.files.push(mockFile);
                });
                if($('input[name=all_thumbnail]')) {
                    $('input[name=all_thumbnail]').val(JSON.stringify(dropzone.files));
                }
            }

            initSortable(container, dropzone);

            const observer = new MutationObserver(function () {
                initSortable(container, dropzone);
            });

            observer.observe(container, { childList: true, subtree: false });
        }
    });

    $(document).on('click', '#kt_modal_new_target_submit', function(e) {
        e.preventDefault();
        const dropzoneElement = myDropzone.previewsContainer || $(myDropzone.element).find('.dz-preview').parent()[0];
        const dt = new DataTransfer();
        const allFiles = [];
        $(dropzoneElement).find('.dz-preview').each(function () {
            const name = $(this).find('.dz-filename > span').text();
            const file = myDropzone.files.find(f => f.name === name);
            if(file) {
                allFiles.push(file);
                if (file instanceof File) {
                    dt.items.add(file);
                }
            }
        });
        if($('input[name=all_thumbnail]').length) {
            $('input[name=all_thumbnail]').val(JSON.stringify(allFiles));
        }
        $('#thumbnail-input')[0].files = dt.files;
        $('#kt_modal_new_target_form').submit();
    })
});
