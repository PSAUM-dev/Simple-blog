<link rel="stylesheet" href="/assets/dist/css/texteditor.css" />
<link rel="stylesheet" href="/assets/dist/css/boxicons.min.css" />

<x-dashboard-layout>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Le <a target="_blank" class="text-muted" href="{{ route('post.show', session('post')) }}">nouvel article</a> a
            bien
            été créé :
        </div>
    @endif

    <form id="articleForm" method="post" action="{{ route('admin.posts.store') }}">
        @csrf

        <div class="">

            <div class="toolbar">

                <input type="text" class="mb-4" style="
                    font-size: x-large;
                    border: 0;
                    background-color: transparent;
                    width: 50%;
                " value="Sans Titre" name="name" placeholder="Sans Titre..." />

                <div class="head">
                    <select onchange="formatDoc('formatBlock', this.value); this.selectedIndex=0;">
                        <option value="" selected="" hidden="" disabled="">Format</option>
                        <option value="h1">Heading 1</option>
                        <option value="h2">Heading 2</option>
                        <option value="h3">Heading 3</option>
                        <option value="h4">Heading 4</option>
                        <option value="h5">Heading 5</option>
                        <option value="h6">Heading 6</option>
                        <option value="p">Paragraph</option>
                    </select>
                    <select onchange="formatDoc('fontSize', this.value); this.selectedIndex=0;">
                        <option value="" selected="" hidden="" disabled="">Font size</option>
                        <option value="1">Extra small</option>
                        <option value="2">Small</option>
                        <option value="3">Regular</option>
                        <option value="4">Medium</option>
                        <option value="5">Large</option>
                        <option value="6">Extra Large</option>
                        <option value="7">Big</option>
                    </select>

                    <div class="color">
                        <span>Color</span>
                        <input type="color" oninput="formatDoc('foreColor', this.value); this.value='#000000';">
                    </div>

                    <div class="color">
                        <span>Background</span>
                        <input type="color" oninput="formatDoc('hiliteColor', this.value); this.value='#000000';">
                    </div>

                </div>

                <div class="btn-toolbar">
                    <button onclick="formatDoc('undo')"><i class='bx bx-undo'></i></button>
                    <button onclick="formatDoc('redo')"><i class='bx bx-redo'></i></button>
                    <button onclick="formatDoc('bold')"><i class='bx bx-bold'></i></button>
                    <button onclick="formatDoc('underline')"><i class='bx bx-underline'></i></button>
                    <button onclick="formatDoc('italic')"><i class='bx bx-italic'></i></button>
                    <button onclick="formatDoc('strikeThrough')"><i class='bx bx-strikethrough'></i></button>
                    <button onclick="formatDoc('justifyLeft')"><i class='bx bx-align-left'></i></button>
                    <button onclick="formatDoc('justifyCenter')"><i class='bx bx-align-middle'></i></button>
                    <button onclick="formatDoc('justifyRight')"><i class='bx bx-align-right'></i></button>
                    <button onclick="formatDoc('justifyFull')"><i class='bx bx-align-justify'></i></button>
                    <button onclick="formatDoc('insertOrderedList')"><i class='bx bx-list-ol'></i></button>
                    <button onclick="formatDoc('insertUnorderedList')"><i class='bx bx-list-ul'></i></button>
                    <button onclick="addLink()"><i class='bx bx-link'></i></button>
                    <button onclick="formatDoc('unlink')"><i class='bx bx-unlink'></i></button>
                    <button id="show-code" data-active="false">&lt;/&gt;</button>
                </div>

            </div>


            <input type="hidden" id="hiddenContent" name="content" />

            <div id="content" name="div_content" class="bg-contentEditor" contenteditable="true" spellcheck="false">
                Contenu de l'article ici...
            </div>

        </div>

        <div class="mt-4 col-12 col-xl-3">
            <select class="form-control" name="category_id" value="-1">
                <option value="" class="text-muted">Choisir la catégorie...</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>

            @if (session('error') == 'notset.category')
                <p class="text-danger">Veuillez selectionner une catégorie</p>
            @endif
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-dark">Enregistrer</button>
        </div>

    </form>

    <script>

        document.getElementById('articleForm').addEventListener(
            'submit',
            (_event) => {
                const articleContent = document.querySelector('#content').innerHTML;
                document.getElementById('hiddenContent').value = articleContent;
            }
        );

    </script>

    <script src="/assets/dist/js/texteditor.js"></script>

</x-dashboard-layout>