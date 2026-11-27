<!-- Modal Create Product -->
<div class="modal fade" id="createProductModal" tabindex="-1"
    aria-labelledby="createProductModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="createProductModalLabel">
                    Create Product
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <!-- Form Create Product -->
            <form id="createProductForm"
                method="POST"
                action="{{ route('products.store') }}"
                enctype="multipart/form-data">

                @csrf

                <!-- Modal Body -->
                <div class="modal-body">

                    <!-- Product Name -->
                    <div class="mb-3 row">
                        <label for="name" class="col-sm-3 col-form-label">
                            Product Name
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                required>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="mb-3 row">
                        <label for="price" class="col-sm-3 col-form-label">
                            Price
                        </label>

                        <div class="col-sm-9">
                            <input type="number"
                                class="form-control"
                                id="price"
                                name="price"
                                required>
                        </div>
                    </div>

                    <!-- Stock -->
                    <div class="mb-3 row">
                        <label for="stock" class="col-sm-3 col-form-label">
                            Stock
                        </label>

                        <div class="col-sm-9">
                            <input type="number"
                                class="form-control"
                                id="stock"
                                name="stock"
                                required>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3 row">
                        <label for="description" class="col-sm-3 col-form-label">
                            Description
                        </label>

                        <div class="col-sm-9">
                            <textarea
                                class="form-control"
                                id="description"
                                name="description"
                                required></textarea>
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="mb-3 row">
                        <label for="image" class="col-sm-3 col-form-label">
                            Image
                        </label>

                        <div class="col-sm-9">
                            <input type="file"
                                class="form-control"
                                id="image"
                                name="image"
                                accept=".jpg,.jpeg,.png"
                                required>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit"
                        class="btn btn-primary">
                        Save changes
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>