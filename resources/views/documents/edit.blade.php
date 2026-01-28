@extends('layouts.app')

@section('title', 'Modifier le document')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">Modifier le document</h1>
            <p class="mt-1 text-sm text-[#706f6c]">{{ $document->document_number }}</p>
        </div>
        <a href="{{ route('documents.show', $document) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-[#1b1b18] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    <form id="invoice-form" action="{{ route('documents.update', $document) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Informations generales -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
            <h3 class="text-lg font-medium text-[#1b1b18] mb-4">Informations generales</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-medium text-[#1b1b18] mb-1">Type</label>
                    <input type="text" value="{{ $document->type_label }}" disabled
                        class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] bg-[#f5f5f3] text-[#706f6c]">
                </div>
                <div>
                    <label for="document_date" class="block text-sm font-medium text-[#1b1b18] mb-1">Date *</label>
                    <input type="date" id="document_date" name="document_date"
                        value="{{ old('document_date', $document->document_date->format('Y-m-d')) }}" required
                        class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                </div>
                <div>
                    <label for="client_id" class="block text-sm font-medium text-[#1b1b18] mb-1">Client *</label>
                    <select id="client_id" name="client_id" required
                        class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ $document->client_id == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-[#1b1b18] mb-1">Statut</label>
                    <select id="status" name="status"
                        class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                        <option value="draft" {{ $document->status == 'draft' ? 'selected' : '' }}>Brouillon</option>
                        <option value="sent" {{ $document->status == 'sent' ? 'selected' : '' }}>Envoye</option>
                        <option value="paid" {{ $document->status == 'paid' ? 'selected' : '' }}>Paye</option>
                        <option value="cancelled" {{ $document->status == 'cancelled' ? 'selected' : '' }}>Annule</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Articles -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-[#1b1b18]">Articles</h3>
                <button type="button" id="add-item-btn"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Ajouter
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#e3e3e0]" id="items-table">
                    <thead class="bg-[#f5f5f3]">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase w-16">N</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase">Produit</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase min-w-[200px]">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase w-24">Qte</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase w-32">Prix unit.</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase w-32">Total</th>
                            <th class="px-4 py-3 w-16"></th>
                        </tr>
                    </thead>
                    <tbody id="items-body" class="bg-white divide-y divide-[#e3e3e0]">
                        @foreach($document->items as $index => $item)
                            <tr class="item-row" data-index="{{ $index }}">
                                <td class="px-4 py-3"><span class="item-number text-sm text-[#706f6c]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td class="px-4 py-3">
                                    <select name="items[{{ $index }}][product_id]" class="product-select w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                                        <option value="">-- Saisie libre --</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-description="{{ $product->description ?? $product->name }}"
                                                {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" name="items[{{ $index }}][description]" value="{{ $item->description }}" required
                                        class="item-description w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" min="1" required
                                        class="item-quantity w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] text-center">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="items[{{ $index }}][unit_price]" value="{{ $item->unit_price }}" min="0" required
                                        class="item-price w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] text-right">
                                </td>
                                <td class="px-4 py-3">
                                    <span class="item-total font-medium text-[#1b1b18]">{{ number_format($item->total, 0, ',', ' ') }} FCFA</span>
                                    <input type="hidden" name="items[{{ $index }}][total]" class="item-total-input" value="{{ $item->total }}">
                                </td>
                                <td class="px-4 py-3">
                                    <button type="button" class="remove-item-btn text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Configuration des colonnes du PDF -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-[#1b1b18]">Colonnes du tableau (PDF)</h3>
                <button type="button" id="add-column-btn"
                    class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-white bg-[#1b1b18] rounded-lg hover:bg-[#1b1b18]/80 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Ajouter une colonne
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#e3e3e0]" id="columns-table">
                    <thead class="bg-[#f5f5f3]">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-[#706f6c] uppercase w-10">#</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-[#706f6c] uppercase">Titre</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-[#706f6c] uppercase">Champ source</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-[#706f6c] uppercase w-24">Largeur</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-[#706f6c] uppercase w-28">Alignement</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-[#706f6c] uppercase w-16"></th>
                        </tr>
                    </thead>
                    <tbody id="columns-body" class="bg-white divide-y divide-[#e3e3e0]">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Totaux et Notes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
                <h3 class="text-lg font-medium text-[#1b1b18] mb-4">Notes</h3>
                <textarea name="notes" rows="4" class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">{{ old('notes', $document->notes) }}</textarea>
            </div>

            <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
                <h3 class="text-lg font-medium text-[#1b1b18] mb-4">Recapitulatif</h3>
                <div class="space-y-3">
                    <div class="flex justify-between py-2">
                        <span class="text-[#706f6c]">Sous-total</span>
                        <span id="subtotal-display" class="font-medium text-[#1b1b18]">{{ number_format($document->subtotal, 0, ',', ' ') }} FCFA</span>
                        <input type="hidden" name="subtotal" id="subtotal-input" value="{{ $document->subtotal }}">
                    </div>
                    <div class="flex justify-between py-2 border-t border-[#e3e3e0]">
                        <div class="flex items-center gap-2">
                            <span class="text-[#706f6c]">TVA</span>
                            <select id="tax-rate" class="text-sm px-2 py-1 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                                <option value="0" {{ $document->tax == 0 ? 'selected' : '' }}>0%</option>
                                <option value="18" {{ $document->tax > 0 ? 'selected' : '' }}>18%</option>
                            </select>
                        </div>
                        <span id="tax-display" class="font-medium text-[#1b1b18]">{{ number_format($document->tax, 0, ',', ' ') }} FCFA</span>
                        <input type="hidden" name="tax" id="tax-input" value="{{ $document->tax }}">
                    </div>
                    <div class="flex justify-between py-3 border-t-2 border-[#1b1b18]">
                        <span class="text-lg font-semibold text-[#1b1b18]">Total</span>
                        <span id="total-display" class="text-xl font-bold text-[#F53003]">{{ number_format($document->total, 0, ',', ' ') }} FCFA</span>
                        <input type="hidden" name="total" id="total-input" value="{{ $document->total }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Boutons -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6 flex justify-end gap-4">
            <a href="{{ route('documents.show', $document) }}"
                class="inline-flex items-center px-6 py-3 text-sm font-medium text-[#1b1b18] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
                Annuler
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-3 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Enregistrer
            </button>
        </div>
    </form>
</div>

<template id="item-row-template">
    <tr class="item-row" data-index="__INDEX__">
        <td class="px-4 py-3"><span class="item-number text-sm text-[#706f6c]">__NUMBER__</span></td>
        <td class="px-4 py-3">
            <select name="items[__INDEX__][product_id]" class="product-select w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                <option value="">-- Saisie libre --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-description="{{ $product->description ?? $product->name }}">{{ $product->name }}</option>
                @endforeach
            </select>
        </td>
        <td class="px-4 py-3"><input type="text" name="items[__INDEX__][description]" required class="item-description w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]" placeholder="Description"></td>
        <td class="px-4 py-3"><input type="number" name="items[__INDEX__][quantity]" value="1" min="1" required class="item-quantity w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] text-center"></td>
        <td class="px-4 py-3"><input type="number" name="items[__INDEX__][unit_price]" value="0" min="0" required class="item-price w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] text-right"></td>
        <td class="px-4 py-3"><span class="item-total font-medium text-[#1b1b18]">0 FCFA</span><input type="hidden" name="items[__INDEX__][total]" class="item-total-input" value="0"></td>
        <td class="px-4 py-3"><button type="button" class="remove-item-btn text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50 transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button></td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let itemIndex = {{ $document->items->count() }};
        const itemsBody = document.getElementById('items-body');
        const addItemBtn = document.getElementById('add-item-btn');
        const template = document.getElementById('item-row-template');
        const taxRateSelect = document.getElementById('tax-rate');

        // Init existing rows
        document.querySelectorAll('.item-row').forEach(row => attachRowEvents(row));

        addItemBtn.addEventListener('click', addItem);
        taxRateSelect.addEventListener('change', calculateTotals);

        function addItem() {
            const html = template.innerHTML.replace(/__INDEX__/g, itemIndex).replace(/__NUMBER__/g, String(itemIndex + 1).padStart(2, '0'));
            const div = document.createElement('tbody');
            div.innerHTML = html;
            const newRow = div.firstElementChild;
            itemsBody.appendChild(newRow);
            attachRowEvents(newRow);
            itemIndex++;
            updateItemNumbers();
        }

        function attachRowEvents(row) {
            const productSelect = row.querySelector('.product-select');
            const descriptionInput = row.querySelector('.item-description');
            const quantityInput = row.querySelector('.item-quantity');
            const priceInput = row.querySelector('.item-price');
            const removeBtn = row.querySelector('.remove-item-btn');

            productSelect?.addEventListener('change', function() {
                const opt = this.options[this.selectedIndex];
                if (opt.value) {
                    descriptionInput.value = opt.dataset.description || opt.text;
                    priceInput.value = opt.dataset.price || 0;
                }
                calculateRowTotal(row);
            });

            quantityInput?.addEventListener('input', () => calculateRowTotal(row));
            priceInput?.addEventListener('input', () => calculateRowTotal(row));
            removeBtn?.addEventListener('click', function() {
                row.remove();
                updateItemNumbers();
                calculateTotals();
            });

            calculateRowTotal(row);
        }

        function calculateRowTotal(row) {
            const qty = parseFloat(row.querySelector('.item-quantity').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const total = qty * price;
            row.querySelector('.item-total').textContent = formatCurrency(total);
            row.querySelector('.item-total-input').value = total;
            calculateTotals();
        }

        function calculateTotals() {
            let subtotal = 0;
            document.querySelectorAll('.item-total-input').forEach(input => subtotal += parseFloat(input.value) || 0);
            const taxRate = parseFloat(taxRateSelect.value) || 0;
            const tax = subtotal * (taxRate / 100);
            const total = subtotal + tax;

            document.getElementById('subtotal-display').textContent = formatCurrency(subtotal);
            document.getElementById('subtotal-input').value = subtotal;
            document.getElementById('tax-display').textContent = formatCurrency(tax);
            document.getElementById('tax-input').value = tax;
            document.getElementById('total-display').textContent = formatCurrency(total);
            document.getElementById('total-input').value = total;
        }

        function updateItemNumbers() {
            document.querySelectorAll('.item-row').forEach((row, i) => {
                row.querySelector('.item-number').textContent = String(i + 1).padStart(2, '0');
            });
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
        }

        // ===== GESTION DES COLONNES =====
        const columnsBody = document.getElementById('columns-body');
        const addColumnBtn = document.getElementById('add-column-btn');

        function addColumnRow(col = {}) {
            const idx = columnsBody.children.length;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-4 py-2 text-sm text-[#706f6c]">${idx + 1}</td>
                <td class="px-4 py-2">
                    <input type="text" name="columns[${idx}][title]" value="${col.title || ''}" required
                        class="w-full text-sm px-3 py-1.5 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]"
                        placeholder="Titre de la colonne">
                </td>
                <td class="px-4 py-2">
                    <select name="columns[${idx}][field]" required
                        class="w-full text-sm px-3 py-1.5 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                        <option value="number" ${col.field === 'number' ? 'selected' : ''}>N° (numero)</option>
                        <option value="description" ${col.field === 'description' ? 'selected' : ''}>Description</option>
                        <option value="quantity" ${col.field === 'quantity' ? 'selected' : ''}>Quantite</option>
                        <option value="unit_price" ${col.field === 'unit_price' ? 'selected' : ''}>Prix unitaire</option>
                        <option value="total" ${col.field === 'total' ? 'selected' : ''}>Total</option>
                    </select>
                </td>
                <td class="px-4 py-2">
                    <input type="text" name="columns[${idx}][width]" value="${col.width || ''}"
                        class="w-full text-sm px-3 py-1.5 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]"
                        placeholder="ex: 20%">
                </td>
                <td class="px-4 py-2">
                    <select name="columns[${idx}][align]"
                        class="w-full text-sm px-3 py-1.5 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                        <option value="left" ${col.align === 'left' ? 'selected' : ''}>Gauche</option>
                        <option value="center" ${col.align === 'center' ? 'selected' : ''}>Centre</option>
                        <option value="right" ${col.align === 'right' ? 'selected' : ''}>Droite</option>
                    </select>
                </td>
                <td class="px-4 py-2">
                    <button type="button" class="remove-col-btn text-red-600 hover:text-red-800 transition p-1 rounded hover:bg-red-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </td>
            `;
            columnsBody.appendChild(tr);
            tr.querySelector('.remove-col-btn').addEventListener('click', function() {
                tr.remove();
                renumberColumns();
            });
        }

        function renumberColumns() {
            columnsBody.querySelectorAll('tr').forEach((tr, i) => {
                tr.querySelector('td').textContent = i + 1;
                tr.querySelectorAll('[name]').forEach(el => {
                    el.name = el.name.replace(/columns\[\d+\]/, `columns[${i}]`);
                });
            });
        }

        addColumnBtn.addEventListener('click', () => addColumnRow());

        // Charger les colonnes existantes du document
        const existingColumns = @json($document->columns_config);
        existingColumns.forEach(col => addColumnRow(col));
    });
</script>
@endpush
