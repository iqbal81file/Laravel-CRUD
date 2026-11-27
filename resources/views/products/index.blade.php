@extends('templates.layout')

@push('style')
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
  crossorigin="anonymous" />
@endpush

@section('content')

<div class="app-content pt-3">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">

        <div class="card">

          {{-- Card Header --}}
          <div class="card-header">

            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="modal"
              data-bs-target="#createProductModal">

              <i class="bi bi-plus-circle me-1"></i>
              PRODUCT

            </button>

            <div class="card-tools">

              <button
                type="button"
                class="btn btn-tool"
                data-lte-toggle="card-collapse"
                aria-label="Collapse card">

                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>

              </button>

              <button
                type="button"
                class="btn btn-tool"
                data-lte-toggle="card-remove"
                aria-label="Remove card">

                <i class="bi bi-x-lg"></i>

              </button>

            </div>
          </div>

          {{-- Card Body --}}
          <div class="card-body">

            {{-- Export Buttons --}}
            <div class="d-flex gap-2 mb-3">

              <button
                id="export-csv"
                type="button"
                class="btn btn-sm btn-outline-secondary">

                <i class="bi bi-filetype-csv me-1"></i>
                Export CSV

              </button>

              <button
                id="export-json"
                type="button"
                class="btn btn-sm btn-outline-secondary">

                <i class="bi bi-filetype-json me-1"></i>
                Export JSON

              </button>

              <button
                id="print-table"
                type="button"
                class="btn btn-sm btn-outline-secondary">

                <i class="bi bi-printer me-1"></i>
                Print

              </button>

            </div>

            {{-- Tabulator Table --}}
            <div id="product-table"></div>

          </div>

          {{-- Card Footer --}}
          <div class="card-footer">
            The footer of the card
          </div>

        </div>

      </div>
    </div>
  </div>
</div>

@endsection


{{-- Modal --}}
@section('modal')
@include('products.modal')
@include('products.edit')
@endsection


@push('script')
<script>
  document.addEventListener('click', function(e) {
    const button = e.target.closest('.btn-edit');

    if (!button) return;

    const id = button.dataset.id;

    fetch("{{ url('products') }}/" + id + "/edit-data")
      .then(response => {
        if (!response.ok) {
          throw new Error('Gagal mengambil data produk');
        }

        return response.json();
      })
      .then(product => {
        document.getElementById('edit_name').value = product.name;
        document.getElementById('edit_price').value = product.price;
        document.getElementById('edit_stock').value = product.stock ?? '';
        document.getElementById('edit_description').value = product.description;

        const preview = document.getElementById('edit_image_preview');

        if (product.image) {
          preview.src = "{{ asset('storage/products') }}/" + encodeURIComponent(product.image);
          preview.classList.remove('d-none');
        } else {
          preview.src = '';
          preview.classList.add('d-none');
        }

        document.getElementById('editProductForm').action =
          "{{ url('products') }}/" + id;

        const modalElement = document.getElementById('editProductModal');

        const editModal = bootstrap.Modal.getOrCreateInstance(modalElement);

        editModal.show();
      })
      .catch(error => {
        console.error(error);
        Swal.fire('Error', error.message, 'error');
      });
  });
</script>
<script>
  // Konfirmasi sebelum menghapus produk
  document.addEventListener('submit', function(e) {

    const form = e.target.closest('form[data-delete-form]');

    if (!form) return;

    e.preventDefault();

    Swal.fire({
      title: "Are you sure?",
      text: "You won't be able to revert this!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes, delete it!",
      cancelButtonText: "Cancel"
    }).then((result) => {

      if (result.isConfirmed) {

        // Kirim form ke Laravel
        HTMLFormElement.prototype.submit.call(form);

      }

    });

  });
</script>
{{-- Notifikasi setelah berhasil menghapus --}}
@if (session()->has('success'))
<script>
  document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
      title: "Berhasil!",
      text: " {{session('success')}}",
      icon: "success",
      confirmButtonColor: "#3085d6"
    });
  });
</script>
@endif

<script
  src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
  crossorigin="anonymous">
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {

    // Membuat tabel Products
    const table = new Tabulator('#product-table', {

      ajaxURL: "{{ route('products.api') }}",

      layout: 'fitColumns',

      filterMode: 'local',

      pagination: 'local',

      paginationSize: 10,

      paginationSizeSelector: [10, 25, 50, 100],

      movableColumns: true,

      columns: [

        {
          title: 'ID',
          field: 'id',

          formatter: function(cell) {
            const page = cell.getTable().getPage();
            const pageSize = cell.getTable().getPageSize();
            const position = cell.getRow().getPosition(true);

            return ((page - 1) * pageSize) + position;
          },
          hozAlign: 'center',
          width: 80,
          headerSort: false,
        },

        {
          title: 'Product Name',
          field: 'name',
        },

        {
          title: 'Price',
          field: 'price',
          formatter: function(cell) {
            const price = Number(cell.getValue());

            return 'Rp ' + price.toLocaleString('id-ID');
          },
        },

        {
          title: 'Stock',
          field: 'stock',
          width: 120,
        },

        {
          title: 'Aksi',
          field: 'id',

          formatter: function(cell) {

            // Mengambil ID produk
            const id = cell.getValue();

            // URL Edit
            const editUrl = "{{ url('products') }}/" + id + "/edit";

            // URL Delete
            const deleteUrl = "{{ url('products') }}/" + id;

            return `
                            <div class="d-flex gap-1 justify-content-center">
                            <button type="button"
    class="btn btn-success btn-sm btn-edit"
    data-id="${id}">

    Edit

</button>
                                <form action="${deleteUrl}"
                                      method="POST"
                                      data-delete-form>

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus

                                    </button>

                                </form>

                            </div>
                        `;
          },

          headerSort: false,

          width: 200,

          hozAlign: 'center',
        }

      ],

    });


    // Export CSV
    document.getElementById('export-csv')
      .addEventListener('click', function() {

        table.download('csv', 'products.csv');

      });


    // Export JSON
    document.getElementById('export-json')
      .addEventListener('click', function() {

        table.download('json', 'products.json');

      });


    // Print
    document.getElementById('print-table')
      .addEventListener('click', function() {

        table.print(false, true);

      });

  });
</script>

@endpush