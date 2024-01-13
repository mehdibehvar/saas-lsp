<!-- Multiple quill editor in one page -->
@include('Script::highlight')
<link href="{{ Vite::asset('resources/assets/js/plugins/quill/quill.snow.css')}}" rel="stylesheet">
<script src="{{ Vite::asset('resources/assets/js/plugins/quill/quill.min.js')}}" type="module"></script>

<!-- image uploader module -->
<link href="{{ Vite::asset('resources/assets/js/plugins/quill/quill.imageUploader.min.css')}}" rel="stylesheet">
<script src="{{ Vite::asset('resources/assets/js/plugins/quill/quill.imageUploader.min.js')}}"></script>


<script type="module">
Quill.register("modules/imageUploader", ImageUploader);
const toolbarItems = [
    [{
        header: [1, 2, 3, 4, false]
    }],
    [{
        'color': []
    }, 'bold', 'underline', {
        'align': []
    }],
    [{
        list: 'bullet'
    }, 'link'],
    ['code-block','image'],
    ['embed']
];


let quill_options = {};

quill_options = {
    modules: {
        toolbar: toolbarItems,
        syntax: true, // Include syntax highlighting module
        imageUploader: {
            upload: file => {
            return new Promise((resolve, reject) => {
                const formData = new FormData();
                formData.append("image", file);
                fetch("",{method: "POST",body: formData})
                .then(response => response.json())
                .then(result => {
                    if(result.status != 200)
                        alert(result.msg);
                    resolve(result.data.url);
                })
                .catch(error => {
                    reject("Upload failed");
                    console.error("Error:", error);
                });
            });
        }
    },
    },
    placeholder: 'شروع به نوشتن کنید ...',
    theme: 'snow' // or 'bubble',
};
var quills = [];
$.each(document.getElementsByClassName('editor'), function(index, editor_tag) {
    var qe_name = editor_tag.getAttribute('name');
    $('<textarea style="display:none" name="' + qe_name + '"></textarea>').insertAfter(editor_tag);
    quills[index] = new Quill(editor_tag, quill_options);
    quills[index].on('text-change', function(delta, oldDelta, source) {
        $('textarea[name="' + qe_name +'"]').html($(editor_tag).find('.ql-editor').html());
    });
    if($(editor_tag).find('.ql-editor').text().length > 0){
        $('textarea[name="' + qe_name +'"]').html($(editor_tag).find('.ql-editor').html());
    }
});
</script>
<!-- Single quill editor in one page -->
