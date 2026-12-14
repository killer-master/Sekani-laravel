@extends('layouts.app')

@section('content')
    <style>
        .category-preview {
            --category-accent: var(--sekani-color, #ff5a0a);
            --category-ink: #242424;
            --category-muted: #777b82;
            min-height: 100vh;
            padding: clamp(1.5rem, 4vw, 3.5rem) 0;
            background:
                radial-gradient(ellipse at 92% 4%, rgba(255, 90, 10, .08), transparent 30rem),
                #f5f6f8;
        }

        .category-preview-shell {
            max-width: 1180px;
        }

        .category-preview-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .6rem;
            margin-bottom: 1.5rem;
            color: #a0a3a8;
            font-size: .85rem;
        }

        .category-preview-breadcrumb a {
            color: #62666c;
            text-decoration: none;
        }

        .category-preview-breadcrumb a:hover,
        .category-preview-breadcrumb .current {
            color: var(--category-accent);
        }

        .category-preview-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .category-preview-eyebrow {
            color: var(--category-accent);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .category-preview-title {
            margin: .35rem 0;
            color: var(--category-ink);
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 500;
            letter-spacing: -.035em;
        }

        .category-preview-description {
            margin: 0;
            color: var(--category-muted);
            line-height: 1.65;
        }

        .category-preview-add {
            display: inline-flex;
            min-height: 3rem;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            border: 0;
            border-radius: .75rem;
            padding: .75rem 1.1rem;
            background: var(--category-accent);
            box-shadow: 0 8px 20px rgba(255, 90, 10, .18);
            color: #fff;
            font-size: .9rem;
            font-weight: 700;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .category-preview-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px #ff5a0a40;
            background: #ff5a0a40;
        }

        .category-preview-panel {
            overflow: hidden;
            border: 1px solid #e8eaed;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 10px 32px rgba(31, 35, 40, .05);
        }

        .category-preview-panel-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            border-bottom: 1px solid #eef0f2;
            padding: 1.2rem 1.4rem;
        }

        .category-preview-panel-heading h2 {
            margin: 0;
            color: var(--category-ink);
            font-size: 1rem;
            font-weight: 750;
        }

        .category-preview-count {
            border-radius: 999px;
            padding: .35rem .7rem;
            background: #fff2eb;
            color: var(--category-accent);
            font-size: .76rem;
            font-weight: 750;
        }

        .category-preview-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .category-preview-table {
            width: 100%;
            border-collapse: collapse;
        }

        .category-preview-table th {
            padding: .9rem 1.4rem;
            background: #fafbfc;
            color: #858991;
            font-size: .69rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .category-preview-table td {
            border-top: 1px solid #f0f1f3;
            padding: 1rem 1.4rem;
            color: #666b72;
            font-size: .9rem;
            vertical-align: middle;
        }

        .category-preview-name {
            display: flex;
            align-items: center;
            gap: .8rem;
            color: var(--category-ink) !important;
            font-weight: 700;
        }

        .category-preview-name-icon {
            display: grid;
            width: 2.45rem;
            height: 2.45rem;
            flex: 0 0 2.45rem;
            place-items: center;
            border-radius: .75rem;
            background: #fff2eb;
            color: var(--category-accent);
        }

        .category-preview-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: .5rem;
        }

        .category-preview-icon-button {
            display: inline-grid;
            width: 2.3rem;
            height: 2.3rem;
            place-items: center;
            border: 1px solid #e8eaed;
            border-radius: .65rem;
            background: #fff;
            color: #565b62;
            text-decoration: none;
            transition: color .18s ease, border-color .18s ease, background-color .18s ease;
        }

        .category-preview-icon-button:hover {
            border-color: var(--category-accent);
            background: #fff6f1;
            color: var(--category-accent);
        }

        .category-preview-icon-button.danger:hover {
            border-color: #dc3545;
            background: #fff1f2;
            color: #dc3545;
        }

        .category-preview-empty {
            padding: 4rem 1.5rem;
            text-align: center;
        }

        .category-preview-empty-icon {
            display: grid;
            width: 3.5rem;
            height: 3.5rem;
            margin: 0 auto 1rem;
            place-items: center;
            border-radius: 1rem;
            background: #fff2eb;
            color: var(--category-accent);
            font-size: 1.3rem;
        }

        .category-preview-empty h3 {
            color: var(--category-ink);
            font-size: 1.1rem;
            font-weight: 750;
        }

        .category-preview-empty p {
            color: var(--category-muted);
        }

        .category-preview-modal .modal-content {
            border: 1px solid #eceef0;
            border-radius: 1rem;
            box-shadow: 0 24px 70px rgba(20, 25, 30, .18);
        }

        .category-preview-modal .modal-header,
        .category-preview-modal .modal-body,
        .category-preview-modal .modal-footer {
            padding-right: clamp(1rem, 4vw, 1.5rem);
            padding-left: clamp(1rem, 4vw, 1.5rem);
        }

        .category-preview-modal .form-control {
            min-height: 3rem;
            border-radius: .7rem;
        }

        .category-preview-modal .form-control:focus {
            border-color: var(--category-accent);
            box-shadow: 0 0 0 .2rem rgba(255, 90, 10, .14);
        }

        @media (max-width: 767.98px) {
            .category-preview-header {
                align-items: stretch;
            }

            .category-preview-add {
                width: 100%;
            }

            .category-preview-table thead {
                display: none;
            }

            .category-preview-table,
            .category-preview-table tbody,
            .category-preview-table tr,
            .category-preview-table td {
                display: block;
                width: 100%;
            }

            .category-preview-table tr {
                position: relative;
                padding: .95rem 1rem;
                border-top: 1px solid #f0f1f3;
            }

            .category-preview-table tbody tr:first-child {
                border-top: 0;
            }

            .category-preview-table td {
                border: 0;
                padding: .3rem 0;
            }

            .category-preview-table td[data-label]::before {
                display: block;
                margin-bottom: .15rem;
                color: #92969c;
                content: attr(data-label);
                font-size: .64rem;
                font-weight: 800;
                letter-spacing: .09em;
                text-transform: uppercase;
            }

            .category-preview-table td.category-preview-actions-cell {
                position: absolute;
                top: .8rem;
                right: .8rem;
                width: auto;
            }

            .category-preview-name {
                padding-right: 5.5rem !important;
                font-size: 1rem !important;
            }

            .category-preview-actions {
                justify-content: flex-end;
            }

            .category-preview-panel-heading {
                padding: 1rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .category-preview-add,
            .category-preview-icon-button {
                transition: none;
            }
        }
    </style>

    <main class="category-preview">
        <div class="container category-preview-shell">
            <nav class="category-preview-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home.page') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('eatery.index') }}">Eatery</a>
                <span aria-hidden="true">/</span>
                <span class="current" aria-current="page">Categories</span>
            </nav>

            <header class="category-preview-header">
                <div>
                    <div class="category-preview-eyebrow">Menu organization</div>
                    <h1 class="category-preview-title">Eatery categories</h1>
                    <p class="category-preview-description">Organize the menu so guests can find what they’re craving.</p>
                </div>
                <button type="button" class="btn category-preview-add" data-bs-toggle="modal"
                    data-bs-target="#categoryPreviewCreateModal">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    Add category
                </button>
            </header>

            <section class="category-preview-panel" aria-labelledby="category-preview-list-title">
                <div class="category-preview-panel-heading">
                    <h2 id="category-preview-list-title">All categories</h2>
                    <span class="category-preview-count">{{ $categories->count() }} {{ Str::plural('category', $categories->count()) }}</span>
                </div>

                @if ($categories->isNotEmpty())
                    <div class="category-preview-table-wrap">
                        <table class="category-preview-table">
                            <thead>
                                <tr>
                                    <th scope="col">Category</th>
                                    <th scope="col">Created</th>
                                    <th scope="col">Last updated</th>
                                    <th scope="col" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td class="category-preview-name">
                                            <span class="category-preview-name-icon">
                                                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                                            </span>
                                            <span>{{ $category->name }}</span>
                                        </td>
                                        <td data-label="Created">{{ $category->created_at->format('M d, Y') }}</td>
                                        <td data-label="Last updated">{{ $category->updated_at->diffForHumans() }}</td>
                                        <td class="category-preview-actions-cell">
                                            <div class="category-preview-actions">
                                                <a href="{{ route('eaterycategory.edit', $category->id) }}"
                                                    class="category-preview-icon-button"
                                                    aria-label="Edit {{ $category->name }}">
                                                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                                </a>
                                                <form action="{{ route('eaterycategory.destroy', $category->id) }}"
                                                    method="POST" class="delete-form-category">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="category-preview-icon-button danger"
                                                        aria-label="Delete {{ $category->name }}">
                                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="category-preview-empty">
                        <span class="category-preview-empty-icon">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        </span>
                        <h3>No categories yet</h3>
                        <p>Create your first category to start organizing the eatery menu.</p>
                        <button type="button" class="btn category-preview-add"
                            data-bs-toggle="modal" data-bs-target="#categoryPreviewCreateModal">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            Add your first category
                        </button>
                    </div>
                @endif
            </section>
        </div>

        <div class="modal fade category-preview-modal" id="categoryPreviewCreateModal" tabindex="-1"
            aria-labelledby="categoryPreviewCreateTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('eaterycategory.store') }}" class="modal-content">
                    @csrf
                    <div class="modal-header border-0">
                        <div>
                            <div class="category-preview-eyebrow">Menu setup</div>
                            <h2 class="modal-title fs-5 fw-bold mt-1" id="categoryPreviewCreateTitle">Add a category</h2>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pt-0">
                        <label for="categoryPreviewName" class="form-label fw-semibold">Category name</label>
                        <input type="text" name="name" id="categoryPreviewName"
                            value="{{ old('name') }}" class="form-control"
                            placeholder="For example, Main dishes" required>
                        @error('name')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn category-preview-add">Save category</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
