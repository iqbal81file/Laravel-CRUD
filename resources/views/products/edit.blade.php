
<!-- Modal Edit Product -->
<div class="modal fade" id="editProductModal" tabindex="-1"
    aria-labelledby="editProductModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="editProductModalLabel">
                    Edit Product
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <!-- Form Edit Product -->
            <form id="editProductForm"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Modal Body -->
                <div class="modal-body">

                    <!-- Product Name -->
                    <div class="mb-3 row">
                        <label for="edit_name" class="col-sm-3 col-form-label">
                            Product Name
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="edit_name"
                                name="name"
                                required>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="mb-3 row">
                        <label for="edit_price" class="col-sm-3 col-form-label">
                            Price
                        </label>

                        <div class="col-sm-9">
                            <input type="number"
                                class="form-control"
                                id="edit_price"
                                name="price"
                                required>
                        </div>
                    </div>

                    <!-- Stock -->
                    <div class="mb-3 row">
                        <label for="edit_stock" class="col-sm-3 col-form-label">
                            Stock
                        </label>

                        <div class="col-sm-9">
                            <input type="number"
                                class="form-control"
                                id="edit_stock"
                                name="stock">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3 row">
                        <label for="edit_description" class="col-sm-3 col-form-label">
                            Description
                        </label>

                        <div class="col-sm-9">
                            <textarea
                                class="form-control"
                                id="edit_description"
                                name="description"
                                required></textarea>
                        </div>
                    </div>

                    <!-- Image Preview -->
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">
                            Current Image
                        </label>

                        <div class="col-sm-9">
                            <img
                                id="edit_image_preview"
                                src=""
                                alt="Product Image"
                                class="img-thumbnail d-none"
                                style="max-width: 150px;">
                        </div>
                    </div>

                    <!-- New Image -->
                    <div class="mb-3 row">
                        <label for="edit_image" class="col-sm-3 col-form-label">
                            Change Image
                        </label>

                        <div class="col-sm-9">
                            <input type="file"
                                class="form-control"
                                id="edit_image"
                                name="image"
                                accept=".jpg,.jpeg,.png">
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
                        Update Product
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
