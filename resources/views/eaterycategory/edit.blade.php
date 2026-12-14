@extends('layouts.app')

@section('content')
    <style>
        .category-edit-preview {
            --edit-accent: var(--sekani-color, #ff5a0a);
            --edit-ink: #242424;
            --edit-muted: #777b82;
            min-height: 100vh;
            padding: clamp(1.5rem, 5vw, 4rem) 0;
            background:
                radial-gradient(ellipse at 92% 6%, rgba(255, 90, 10, .08), transparent 28rem),
                #f5f6f8;
        }

        .category-edit-preview .edit-shell {
            max-width: 1000px;
        }

        .category-edit-preview .edit-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .6rem;
            margin-bottom: clamp(1.5rem, 4vw, 2.5rem);
            color: #a0a3a8;
            font-size: .85rem;
        }

        .category-edit-preview .edit-breadcrumb a {
            color: #62666c;
            text-decoration: none;
        }

        .category-edit-preview .edit-breadcrumb a:hover,
        .category-edit-preview .edit-breadcrumb .current {
            color: var(--edit-accent);
        }

        .category-edit-preview .edit-layout {
            display: grid;
            grid-template-columns: minmax(0, .85fr) minmax(0, 1.4fr);
            overflow: hidden;
            border: 1px solid #e8eaed;
            border-radius: 1.2rem;
            background: #fff;
            box-shadow: 0 18px 50px rgba(31, 35, 40, .07);
        }

        .category-edit-preview .edit-aside {
            position: relative;
            display: flex;
            min-height: 340px;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: clamp(1.5rem, 4vw, 2.5rem);
            background:
                radial-gradient(circle at 100% 0%, rgba(255, 255, 255, .13), transparent 18rem),
                linear-gradient(145deg, #292929, #171717);
            color: #fff;
        }

        .category-edit-preview .edit-aside::after {
            position: absolute;
            right: -5rem;
            bottom: -6rem;
            width: 18rem;
            height: 18rem;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            box-shadow: 0 0 0 2rem rgba(255, 255, 255, .025), 0 0 0 4rem rgba(255, 255, 255, .02);
            content: "";
            pointer-events: none;
        }

        .category-edit-preview .edit-aside-icon {
            display: grid;
            width: 3.2rem;
            height: 3.2rem;
            place-items: center;
            border: 1px solid rgba(255, 90, 10, .42);
            border-radius: 1rem;
            background: rgba(255, 90, 10, .14);
            color: #ff7a3d;
            font-size: 1.25rem;
        }

        .category-edit-preview .edit-aside h1 {
            position: relative;
            z-index: 1;
            margin: 2rem 0 .75rem;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(1.8rem, 3.6vw, 2.65rem);
            font-weight: 500;
            letter-spacing: -.035em;
            line-height: 1.08;
        }

        .category-edit-preview .edit-aside p {
            position: relative;
            z-index: 1;
            margin: 0;
            color: #c9c9c9;
            font-size: .92rem;
            line-height: 1.75;
        }

        .category-edit-preview .edit-current {
            position: relative;
            z-index: 1;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, .13);
            padding-top: 1rem;
        }

        .category-edit-preview .edit-current-label {
            display: block;
            margin-bottom: .35rem;
            color: #a9a9a9;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }

        .category-edit-preview .edit-current-name {
            color: #fff;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        .category-edit-preview .edit-form-panel {
            padding: clamp(1.4rem, 4vw, 3rem);
        }

        .category-edit-preview .edit-form-eyebrow {
            color: var(--edit-accent);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .category-edit-preview .edit-form-title {
            margin: .45rem 0 .5rem;
            color: var(--edit-ink);
            font-size: 1.45rem;
            font-weight: 750;
        }

        .category-edit-preview .edit-form-copy {
            margin-bottom: 2rem;
            color: var(--edit-muted);
            font-size: .9rem;
            line-height: 1.65;
        }

        .category-edit-preview .form-label {
            color: #34373b;
            font-size: .86rem;
            font-weight: 700;
        }

        .category-edit-preview .form-control {
            min-height: 3.2rem;
            border: 1px solid #dfe2e6;
            border-radius: .75rem;
            padding: .8rem 1rem;
            color: var(--edit-ink);
        }

        .category-edit-preview .form-control:focus {
            border-color: var(--edit-accent);
            box-shadow: 0 0 0 .2rem rgba(255, 90, 10, .13);
        }

        .category-edit-preview .edit-field-hint {
            margin-top: .55rem;
            color: var(--edit-muted);
            font-size: .78rem;
        }

        .category-edit-preview .edit-error {
            margin-top: .45rem;
            color: #c62828;
            font-size: .82rem;
        }

        .category-edit-preview .edit-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: .7rem;
            margin-top: 2rem;
            border-top: 1px solid #eef0f2;
            padding-top: 1.25rem;
        }

        .category-edit-preview .edit-cancel,
        .category-edit-preview .edit-submit {
            display: inline-flex;
            min-height: 2.9rem;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            border-radius: .7rem;
            padding: .7rem 1.1rem;
            font-size: .88rem;
            font-weight: 700;
            text-decoration: none;
            transition: transform .18s ease, background-color .18s ease, border-color .18s ease;
        }

        .category-edit-preview .edit-cancel {
            border: 1px solid #dfe2e6;
            background: #fff;
            color: #4c5056;
        }

        .category-edit-preview .edit-cancel:hover {
            border-color: #bfc3c8;
            background: #f7f8f9;
            color: #282b2f;
        }

        .category-edit-preview .edit-submit {
            border: 1px solid var(--edit-accent);
            background: var(--edit-accent);
            color: #fff;
        }

        .category-edit-preview .edit-submit:hover {
            transform: translateY(-1px);
            background: #e94d00;
            color: #fff;
        }

        @media (max-width: 767.98px) {
            .category-edit-preview .edit-layout {
                grid-template-columns: 1fr;
                border-radius: 1rem;
            }

            .category-edit-preview .edit-aside {
                min-height: auto;
                padding: 1.35rem;
            }

            .category-edit-preview .edit-aside h1 {
                margin-top: 1.1rem;
                font-size: 1.8rem;
            }

            .category-edit-preview .edit-aside p {
                max-width: 36rem;
            }

            .category-edit-preview .edit-current {
                margin-top: 1.2rem;
            }

            .category-edit-preview .edit-form-panel {
                padding: clamp(1.25rem, 5vw, 2rem);
            }
        }

        @media (max-width: 420px) {
            .category-edit-preview .edit-actions {
                flex-direction: column-reverse;
            }

            .category-edit-preview .edit-actions > * {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .category-edit-preview .edit-cancel,
            .category-edit-preview .edit-submit {
                transition: none;
            }
        }
    </style>

    <main class="category-edit-preview">
        <div class="container edit-shell">
            <nav class="edit-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home.page') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('eatery.index') }}">Eatery</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('eaterycategory.index') }}">Categories</a>
                <span aria-hidden="true">/</span>
                <span class="current" aria-current="page">Edit</span>
            </nav>

            <section class="edit-layout">
                <aside class="edit-aside">
                    <div>
                        <span class="edit-aside-icon">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        </span>
                        <h1>Keep your menu organized.</h1>
                        <p>Update a category name to keep your eatery menu clear and easy for guests to browse.</p>
                    </div>
                    <div class="edit-current">
                        <span class="edit-current-label">Currently editing</span>
                        <span class="edit-current-name">{{ $category->name }}</span>
                    </div>
                </aside>

                <div class="edit-form-panel">
                    <div class="edit-form-eyebrow">Menu management</div>
                    <h2 class="edit-form-title">Edit category</h2>
                    <p class="edit-form-copy">Make your change below. The category name will be updated across the menu.</p>

                    <form action="{{ route('eaterycategory.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="category-preview-name" class="form-label">Category name</label>
                            <input
                                type="text"
                                id="category-preview-name"
                                name="name"
                                value="{{ old('name', $category->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter a category name"
                                required
                                autofocus
                            >
                            @error('name')
                                <div class="edit-error" role="alert">{{ $message }}</div>
                            @else
                                <div class="edit-field-hint">Choose a short, recognizable name customers will understand.</div>
                            @enderror
                        </div>

                        <div class="edit-actions">
                            <a href="{{ route('eaterycategory.index') }}" class="edit-cancel">
                                Cancel
                            </a>
                            <button type="submit" class="edit-submit">
                                <i class="fa-solid fa-check" aria-hidden="true"></i>
                                Save changes
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>
@endsection
