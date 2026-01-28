@extends('layouts.app')

@section('title', 'Nouveau document')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-[#1b1b18]">Nouveau document</h1>
            <p class="mt-1 text-sm text-[#706f6c]">Creez une facture, devis ou bordereau.</p>
        </div>
        <a href="{{ route('documents.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-[#1b1b18] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    <form id="invoice-form" action="{{ route('documents.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Informations generales -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
            <h3 class="text-lg font-medium text-[#1b1b18] mb-4">Informations generales</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Type de document -->
                <div>
                    <label for="document_type" class="block text-sm font-medium text-[#1b1b18] mb-1">
                        Type de document <span class="text-red-500">*</span>
                    </label>
                    <select id="document_type" name="document_type" required
                        class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                        <option value="">Selectionnez un type</option>
                        <option value="proforma" {{ old('document_type') == 'proforma' ? 'selected' : '' }}>Facture Proforma</option>
                        <option value="definitive" {{ old('document_type') == 'definitive' ? 'selected' : '' }}>Facture Definitive</option>
                        <option value="devis" {{ old('document_type') == 'devis' ? 'selected' : '' }}>Devis</option>
                        <option value="bordereau" {{ old('document_type') == 'bordereau' ? 'selected' : '' }}>Bordereau de Livraison</option>
                    </select>
                    @error('document_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date -->
                <div>
                    <label for="document_date" class="block text-sm font-medium text-[#1b1b18] mb-1">
                        Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="document_date" name="document_date"
                        value="{{ old('document_date', date('Y-m-d')) }}" required
                        class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                    @error('document_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Client -->
                <div>
                    <label for="client_id" class="block text-sm font-medium text-[#1b1b18] mb-1">
                        Client <span class="text-red-500">*</span>
                    </label>
                    <select id="client_id" name="client_id" required
                        class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                        <option value="">Selectionnez un client</option>
                        @isset($clients)
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        @endisset
                    </select>
                    @error('client_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Statut -->
                <div>
                    <label for="status" class="block text-sm font-medium text-[#1b1b18] mb-1">
                        Statut
                    </label>
                    <select id="status" name="status"
                        class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                        <option value="sent" {{ old('status') == 'sent' ? 'selected' : '' }}>Envoye</option>
                        <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paye</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Lignes de facture -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-[#1b1b18]">Articles / Prestations</h3>
                <button type="button" id="add-item-btn"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Ajouter une ligne
                </button>
            </div>

            <!-- Tableau des articles -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#e3e3e0]" id="items-table">
                    <thead class="bg-[#f5f5f3]">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider w-16">N</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider">Produit</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider min-w-[250px]">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider w-24">Quantite</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider w-32">Prix unitaire</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider w-32">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-[#706f6c] uppercase tracking-wider w-16">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="items-body" class="bg-white divide-y divide-[#e3e3e0]">
                        <!-- Les lignes seront ajoutees dynamiquement -->
                    </tbody>
                </table>
            </div>

            <!-- Message si aucun article -->
            <div id="empty-state" class="text-center py-12 text-[#706f6c]">
                <svg class="mx-auto h-12 w-12 text-[#e3e3e0]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                </svg>
                <p class="mt-2">Aucun article ajoute</p>
                <p class="text-sm">Cliquez sur "Ajouter une ligne" pour commencer</p>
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
            <!-- Notes -->
            <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
                <h3 class="text-lg font-medium text-[#1b1b18] mb-4">Notes</h3>
                <textarea id="notes" name="notes" rows="5"
                    placeholder="Ajoutez des notes ou conditions particulieres..."
                    class="w-full px-4 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">{{ old('notes') }}</textarea>
            </div>

            <!-- Recapitulatif -->
            <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
                <h3 class="text-lg font-medium text-[#1b1b18] mb-4">Recapitulatif</h3>

                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2">
                        <span class="text-[#706f6c]">Sous-total HT</span>
                        <span id="subtotal-display" class="font-medium text-[#1b1b18]">0 FCFA</span>
                        <input type="hidden" name="subtotal" id="subtotal-input" value="0">
                    </div>

                    <div class="flex justify-between items-center py-2 border-t border-[#e3e3e0]">
                        <div class="flex items-center gap-2">
                            <span class="text-[#706f6c]">TVA</span>
                            <select id="tax-rate" class="text-sm px-2 py-1 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                                <option value="0">0%</option>
                                <option value="18">18%</option>
                                <option value="20">20%</option>
                            </select>
                        </div>
                        <span id="tax-display" class="font-medium text-[#1b1b18]">0 FCFA</span>
                        <input type="hidden" name="tax" id="tax-input" value="0">
                    </div>

                    <div class="flex justify-between items-center py-3 border-t-2 border-[#1b1b18]">
                        <span class="text-lg font-semibold text-[#1b1b18]">Total TTC</span>
                        <span id="total-display" class="text-xl font-bold text-[#F53003]">0 FCFA</span>
                        <input type="hidden" name="total" id="total-input" value="0">
                    </div>
                </div>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="bg-white rounded-xl border border-[#e3e3e0] shadow-sm p-6">
            <div class="flex flex-col sm:flex-row gap-4 justify-end">
                <button type="button" onclick="saveDraft()"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-medium text-[#1b1b18] bg-white border border-[#e3e3e0] rounded-lg hover:bg-[#f5f5f3] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                    </svg>
                    Enregistrer brouillon
                </button>

                <button type="submit" id="submit-btn"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-medium text-white bg-[#F53003] rounded-lg hover:bg-[#F53003]/90 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Creer le document
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Template pour une ligne d'article -->
<template id="item-row-template">
    <tr class="item-row" data-index="__INDEX__">
        <td class="px-4 py-3">
            <span class="item-number text-sm text-[#706f6c]">__NUMBER__</span>
        </td>
        <td class="px-4 py-3">
            <select name="items[__INDEX__][product_id]" class="product-select w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]">
                <option value="">-- Saisie libre --</option>
                @isset($products)
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-description="{{ $product->description ?? $product->name }}">
                            {{ $product->name }}
                        </option>
                    @endforeach
                @endisset
            </select>
        </td>
        <td class="px-4 py-3">
            <input type="text" name="items[__INDEX__][description]" required
                class="item-description w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003]"
                placeholder="Description de l'article">
        </td>
        <td class="px-4 py-3">
            <input type="number" name="items[__INDEX__][quantity]" min="1" value="1" required
                class="item-quantity w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] text-center">
        </td>
        <td class="px-4 py-3">
            <input type="number" name="items[__INDEX__][unit_price]" min="0" step="1" value="0" required
                class="item-price w-full text-sm px-3 py-2 rounded-lg border border-[#e3e3e0] focus:border-[#F53003] focus:ring-1 focus:ring-[#F53003] text-right">
        </td>
        <td class="px-4 py-3">
            <span class="item-total font-medium text-[#1b1b18]">0 FCFA</span>
            <input type="hidden" name="items[__INDEX__][total]" class="item-total-input" value="0">
        </td>
        <td class="px-4 py-3">
            <button type="button" class="remove-item-btn text-red-600 hover:text-red-800 transition p-1 rounded hover:bg-red-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Variables globales
        let itemIndex = 0;
        const itemsBody = document.getElementById('items-body');
        const emptyState = document.getElementById('empty-state');
        const addItemBtn = document.getElementById('add-item-btn');
        const template = document.getElementById('item-row-template');
        const taxRateSelect = document.getElementById('tax-rate');

        // Ajouter une premiere ligne par defaut
        addItem();

        // Event listener pour ajouter une ligne
        addItemBtn.addEventListener('click', addItem);

        // Event listener pour le taux de TVA
        taxRateSelect.addEventListener('change', calculateTotals);

        // Fonction pour ajouter une ligne
        function addItem() {
            const html = template.innerHTML
                .replace(/__INDEX__/g, itemIndex)
                .replace(/__NUMBER__/g, String(itemIndex + 1).padStart(2, '0'));

            const tempDiv = document.createElement('tbody');
            tempDiv.innerHTML = html;
            const newRow = tempDiv.firstElementChild;

            itemsBody.appendChild(newRow);
            emptyState.classList.add('hidden');

            // Attacher les events a la nouvelle ligne
            attachRowEvents(newRow);

            itemIndex++;
            updateItemNumbers();
        }

        // Attacher les events a une ligne
        function attachRowEvents(row) {
            const productSelect = row.querySelector('.product-select');
            const descriptionInput = row.querySelector('.item-description');
            const quantityInput = row.querySelector('.item-quantity');
            const priceInput = row.querySelector('.item-price');
            const removeBtn = row.querySelector('.remove-item-btn');

            // Selection de produit
            productSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    const price = selectedOption.dataset.price || 0;
                    const description = selectedOption.dataset.description || selectedOption.text;
                    descriptionInput.value = description;
                    priceInput.value = price;
                }
                calculateRowTotal(row);
            });

            // Calcul lors de la modification
            quantityInput.addEventListener('input', () => calculateRowTotal(row));
            priceInput.addEventListener('input', () => calculateRowTotal(row));

            // Suppression de ligne
            removeBtn.addEventListener('click', function() {
                row.remove();
                updateItemNumbers();
                calculateTotals();

                if (itemsBody.children.length === 0) {
                    emptyState.classList.remove('hidden');
                }
            });
        }

        // Calculer le total d'une ligne
        function calculateRowTotal(row) {
            const quantity = parseFloat(row.querySelector('.item-quantity').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const total = quantity * price;

            row.querySelector('.item-total').textContent = formatCurrency(total);
            row.querySelector('.item-total-input').value = total;

            calculateTotals();
        }

        // Calculer les totaux generaux
        function calculateTotals() {
            let subtotal = 0;
            document.querySelectorAll('.item-total-input').forEach(input => {
                subtotal += parseFloat(input.value) || 0;
            });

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

        // Mettre a jour les numeros de ligne
        function updateItemNumbers() {
            const rows = itemsBody.querySelectorAll('.item-row');
            rows.forEach((row, index) => {
                row.querySelector('.item-number').textContent = String(index + 1).padStart(2, '0');
            });
        }

        // Formater en monnaie
        function formatCurrency(amount) {
            return new Intl.NumberFormat('fr-FR', {
                style: 'decimal',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(amount) + ' FCFA';
        }

        // Validation du formulaire
        document.getElementById('invoice-form').addEventListener('submit', function(e) {
            const items = itemsBody.querySelectorAll('.item-row');
            if (items.length === 0) {
                e.preventDefault();
                alert('Veuillez ajouter au moins un article.');
                return false;
            }

            // Verifier que tous les articles ont une description
            let valid = true;
            items.forEach(row => {
                const description = row.querySelector('.item-description').value.trim();
                const quantity = row.querySelector('.item-quantity').value;
                const price = row.querySelector('.item-price').value;

                if (!description || !quantity || quantity < 1) {
                    valid = false;
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires pour chaque article.');
                return false;
            }
        });

        // ===== GESTION DES COLONNES =====
        const columnsBody = document.getElementById('columns-body');
        const addColumnBtn = document.getElementById('add-column-btn');
        const documentTypeSelect = document.getElementById('document_type');

        const defaultColumnsByType = {
            proforma: [
                { title: 'N°', field: 'number', width: '8%', align: 'center' },
                { title: 'Désignation', field: 'description', width: '42%', align: 'left' },
                { title: 'Quantité', field: 'quantity', width: '15%', align: 'center' },
                { title: 'Prix Unitaire', field: 'unit_price', width: '17%', align: 'right' },
                { title: 'Prix Total', field: 'total', width: '18%', align: 'right' },
            ],
            devis: [
                { title: 'N°', field: 'number', width: '8%', align: 'center' },
                { title: 'Désignation', field: 'description', width: '42%', align: 'left' },
                { title: 'Quantité', field: 'quantity', width: '15%', align: 'center' },
                { title: 'Prix Unitaire', field: 'unit_price', width: '17%', align: 'right' },
                { title: 'Prix Total', field: 'total', width: '18%', align: 'right' },
            ],
            definitive: [
                { title: 'N°', field: 'number', width: '8%', align: 'center' },
                { title: 'Désignation', field: 'description', width: '37%', align: 'left' },
                { title: 'Nombre de mois', field: 'quantity', width: '15%', align: 'center' },
                { title: 'Coût mensuel', field: 'unit_price', width: '20%', align: 'right' },
                { title: 'Montant Total', field: 'total', width: '20%', align: 'right' },
            ],
            bordereau: [
                { title: 'N°', field: 'number', width: '15%', align: 'center' },
                { title: 'Désignation', field: 'description', width: '60%', align: 'left' },
                { title: 'Quantité', field: 'quantity', width: '25%', align: 'center' },
            ],
        };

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

        function loadDefaultColumns(type) {
            columnsBody.innerHTML = '';
            const cols = defaultColumnsByType[type] || defaultColumnsByType.proforma;
            cols.forEach(col => addColumnRow(col));
        }

        addColumnBtn.addEventListener('click', () => addColumnRow());

        documentTypeSelect.addEventListener('change', function() {
            if (this.value) loadDefaultColumns(this.value);
        });

        // Charger les colonnes par defaut au chargement
        const initialType = documentTypeSelect.value || 'proforma';
        if (initialType) loadDefaultColumns(initialType);

        // Exposer la fonction saveDraft globalement
        window.saveDraft = function() {
            document.getElementById('status').value = 'draft';
            document.getElementById('invoice-form').submit();
        };
    });
</script>
@endpush
