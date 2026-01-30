@extends('Agent.common.app')
@section('main')
<style>
    /* ===============================
   CKEDITOR 5 – TEXT VISIBILITY FIX
================================ */

/* Editor main area */
.ck-editor__editable,
.ck-content {
    color: #000 !important;
    background-color: #fff !important;
 
}

/* All inner elements */
.ck-content * {
    color: #000 !important;
}

/* Cursor visible */
.ck-editor__editable {
    caret-color: #000 !important;
}

/* Toolbar icons (dark theme fix) */
.ck.ck-editor__top .ck-toolbar {
    background: #f8f9fa !important;
}

.ck.ck-editor__top .ck-toolbar * {
    color: #333 !important;
}

/* Border & focus */
.ck.ck-editor__main>.ck-editor__editable {
    border-radius: 8px;
    box-shadow: inset 0 0 0 1px #ddd;
}

.ck.ck-editor__main>.ck-editor__editable:focus {
    box-shadow: inset 0 0 0 2px #7c3aed !important;
}

</style>
    <div class="page-wrapper">
        <div class="page-content">
            <div class="card">
                <div class="card-body">

                    <div class="col-12">
                        <div class="card m-b-20">
                            <form action="{{ route('store_all_script') }}" method="post">
                                @csrf
                                <h4 style="text-align: center">Call Script</h4>
                                <textarea class="form-control" height="500px" type="text" name="calling" id="editor">{{ old('name') ? old('name') : $script->calling_script ?? '' }}</textarea>

                                <div class="form-group" style="margin-left:17px">
                                    <div class="w-100 text-center">
                                        <button type="submit" style="margin-top: 20px;" class="btn btn-danger"><i
                                                class="fa fa-user"></i>
                                            Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> <!-- end col -->
                </div> <!-- end row -->
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .then(editor => {
                console.log(editor);
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
