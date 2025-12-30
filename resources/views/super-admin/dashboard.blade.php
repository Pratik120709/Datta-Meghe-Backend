@extends('layouts.app')

@section('content')
    <!-- -------------------------------------------------------------- -->
        <!-- Start Right Content Here -->
        <!-- -------------------------------------------------------------- -->
        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">
                    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                        <div class="flex-grow-1">
                            <h4 class="fs-18 fw-medium m-0">Super Admin Dashboard</h4>
                        </div>
                    </div>

                    <!-- Start Main Widgets -->
                    <div class="row">
                        <div class="col-md-6 col-xxl-3">
                            <div class="card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            class="p-2 bg-primary-subtle rounded-2 border-top border-primary shadow-sm">
                                            <iconify-icon icon="solar:users-group-two-rounded-broken"
                                                class="align-middle fs-26 text-primary"></iconify-icon>
                                        </div>

                                        <div class="d-flex flex-column">
                                            <h5 class="title fs-14 fw-normal text-dark mb-1">Active Users</h5>
                                            <div class="fs-18 fw-medium mb-0 me-2 text-dark mb-1">12,345</div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="card-footer bg-muted-color border-top d-flex align-content-center justify-content-between py-2 overflow-hidden">
                                    <span class="text-success">
                                        <iconify-icon icon="solar:arrow-up-bold-duotone"
                                            class="align-middle fs-16 text-success"></iconify-icon>
                                        12%
                                    </span>
                                    <p class="mb-0 text-dark">From last the month</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xxl-3">
                            <div class="card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            class="p-2 bg-warning-subtle rounded-2 border-top border-warning shadow-sm">
                                            <iconify-icon icon="solar:phone-rounded-broken"
                                                class="align-middle fs-26 text-warning"></iconify-icon>
                                        </div>

                                        <div class="d-flex flex-column">
                                            <div class="fs-14 fw-normal text-dark mb-1">New Contacts</div>
                                            <div class="fs-18 fw-medium mb-0 me-2 text-dark mb-1">1,805</div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="card-footer bg-muted-color border-top d-flex align-content-center justify-content-between py-2 overflow-hidden">
                                    <span class="text-danger">
                                        <span>
                                            <iconify-icon icon="solar:arrow-down-bold-duotone"></iconify-icon>
                                        </span>
                                        5%
                                    </span>
                                    <p class="mb-0 text-dark">From last the month</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xxl-3">
                            <div class="card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-3">
                                        <div
                                            class="p-2 bg-success-subtle rounded-2 border-top border-success shadow-sm">
                                            <iconify-icon icon="solar:verified-check-broken"
                                                class="align-middle fs-26 text-success"></iconify-icon>
                                        </div>

                                        <div class="d-flex flex-column">
                                            <div class="fs-14 fw-normal text-dark mb-1">Revenue Rate</div>
                                            <div class="fs-18 fw-medium mb-0 me-2 text-dark mb-1">35%</div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="card-footer bg-muted-color border-top d-flex align-content-center justify-content-between py-2 overflow-hidden">
                                    <span class="text-success">
                                        <iconify-icon icon="solar:arrow-up-bold-duotone"
                                            class="align-middle fs-16 text-success"></iconify-icon>
                                        9%
                                    </span>
                                    <p class="mb-0 text-dark">From last the month</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xxl-3">
                            <div class="card overflow-hidden">
                                <div class="card-body">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="p-2 bg-danger-subtle rounded-2 border-top border-danger shadow-sm">
                                            <iconify-icon icon="solar:chat-round-money-broken"
                                                class="align-middle fs-26 text-danger"></iconify-icon>
                                        </div>

                                        <div class="d-flex flex-column">
                                            <div class="fs-14 fw-normal text-dark mb-1">Refunds</div>
                                            <div class="fs-18 fw-medium mb-0 me-2 text-dark mb-1">218</div>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="card-footer bg-muted-color border-top d-flex align-content-center justify-content-between py-2 overflow-hidden">
                                    <span class="text-danger">
                                        <iconify-icon icon="solar:arrow-up-bold-duotone"
                                            class="align-middle fs-16 text-danger"></iconify-icon>
                                        22%
                                    </span>
                                    <p class="mb-0 text-dark">Processed this month</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Start Main Widgets -->

                    <!-- Start Recent Transaction Orders -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card overflow-hidden">
                                <div class="card-header">
                                    <div class="d-flex align-items-center">
                                        <h5 class="card-title mb-0">Recent Transaction</h5>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive border rounded-2">
                                        <table class="table text-nowrap table-hover table-traffic mb-0">

                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th>Price</th>
                                                    <th>Customer</th>
                                                    <th>Modified</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Action</th>
                                                </tr>
                                            </thead>

                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/iphone.png"
                                                            class="avatar avatar-sm rounded-2 border me-3 mb-0 p-1" />
                                                        <div>
                                                            <p class="mb-0 text-dark fs-14">iPhone 15 Pro Max</p>
                                                            <p class="text-muted fs-13 mb-0">256Gb, Grey</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">$1,198.00</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">Shani Gracia</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">August 18, 2023</p>
                                                </td>
                                                <td>
                                                    <span class="text-secondary fw-medium fs-12">
                                                        <iconify-icon icon="tabler:progress"
                                                            class="align-middle fs-14 text-secondary"></iconify-icon>
                                                        On Process
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm me-1"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                        <iconify-icon icon="solar:pen-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                        <iconify-icon icon="solar:trash-bin-2-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/watch-01.png"
                                                            class="avatar avatar-sm rounded-2 border me-3 mb-0 p-1" />
                                                        <div>
                                                            <p class="mb-0 text-dark fs-14">Apple Watch SE</p>
                                                            <p class="text-muted fs-13 mb-0">Grey</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">$248.00</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">Fiony Tantri</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">March 09, 2023</p>
                                                </td>
                                                <td>
                                                    <span class="text-success fw-medium fs-12">
                                                        <iconify-icon icon="tabler:circle-dashed-check"
                                                            class="align-middle fs-14 text-success"></iconify-icon>
                                                        Completed
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm me-1"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                        <iconify-icon icon="solar:pen-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                        <iconify-icon icon="solar:trash-bin-2-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/mac.png"
                                                            class="avatar avatar-sm rounded-2 border me-3 mb-0 p-1" />
                                                        <div>
                                                            <p class="mb-0 text-dark fs-14">MacBook Air 13"</p>
                                                            <p class="text-muted fs-13 mb-0">512GB, Space Grey</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">$999.00</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">Aziz Asadel</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">June 21, 2023</p>
                                                </td>
                                                <td>
                                                    <span class="text-success fw-medium fs-12">
                                                        <iconify-icon icon="tabler:circle-dashed-check"
                                                            class="align-middle fs-14 text-success"></iconify-icon>
                                                        Completed
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm me-1"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                        <iconify-icon icon="solar:pen-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                        <iconify-icon icon="solar:trash-bin-2-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/tablates.png"
                                                            class="avatar avatar-sm rounded-2 border me-3 mb-0 p-1" />
                                                        <div>
                                                            <p class="mb-0 text-dark fs-14">iPad 9</p>
                                                            <p class="text-muted fs-13 mb-0">Ross Gold</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">$652.00</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">Russell Vazquez</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">November 13, 2023</p>
                                                </td>
                                                <td>
                                                    <span class="text-danger fw-medium fs-12">
                                                        <iconify-icon icon="tabler:circle-dashed-x"
                                                            class="align-middle fs-14 text-danger"></iconify-icon>
                                                        Canceled
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm me-1"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                        <iconify-icon icon="solar:pen-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                        <iconify-icon icon="solar:trash-bin-2-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="assets/images/products/headphone.png"
                                                            class="avatar avatar-sm rounded-2 border me-3 mb-0 p-1" />
                                                        <div>
                                                            <p class="mb-0 text-dark fs-14">Headphone</p>
                                                            <p class="text-muted fs-13 mb-0">Black</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">$46.00</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-dark">David Ocasio</p>
                                                </td>
                                                <td>
                                                    <p class="mb-0 text-muted">August 21, 2023</p>
                                                </td>
                                                <td>
                                                    <span class="text-warning fw-medium fs-12">
                                                        <iconify-icon icon="tabler:progress"
                                                            class="align-middle fs-14 text-warning"></iconify-icon>
                                                        On Process
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm me-1"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                        <iconify-icon icon="solar:pen-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                    <a aria-label="anchor" class="btn btn-icon btn-sm"
                                                        data-bs-toggle="tooltip" data-bs-original-title="Delete">
                                                        <iconify-icon icon="solar:trash-bin-2-bold-duotone"
                                                            class="align-middle fs-14"></iconify-icon>
                                                    </a>
                                                </td>
                                            </tr>

                                        </table>
                                    </div>
                                </div>

                                <div class="card-footer border-top">
                                    <div class="row align-items-center">
                                        <div class="col-sm">
                                            <div class="text-block text-center text-sm-start">
                                                <span>Showing 2 Entries </span>
                                            </div>
                                        </div>
                                        <div class="col-sm-auto">
                                            <div class="gap-2 justify-content-center d-flex">
                                                <ul class="pagination mb-0">
                                                    <li class="page-item">
                                                        <a class="page-link" href="javascript:void(0);">
                                                            <iconify-icon icon="solar:arrow-left-linear"
                                                                class="mb-0"></iconify-icon>
                                                        </a>
                                                    </li>
                                                    <li class="page-item active">
                                                        <a class="page-link" href="javascript:void(0);">1</a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link" href="javascript:void(0);">2</a>
                                                    </li>
                                                    <li class="page-item">
                                                        <a class="page-link" href="javascript:void(0);">
                                                            <iconify-icon icon="solar:arrow-right-linear"
                                                                class="mb-0"></iconify-icon>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Recent Order -->
                    </div>
                    <!-- End Recent Transaction Orders -->

                </div> <!-- container-fluid -->
            </div> <!-- content -->

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col fs-13 text-muted text-center">
                            &copy;
                            <script>document.write(new Date().getFullYear())</script> - Made by <a href="#!"
                                class="text-reset fw-semibold">Zoyothemes</a>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->

        </div>
        <!-- -------------------------------------------------------------- -->
        <!-- End Right Content Here -->
        <!-- -------------------------------------------------------------- -->
@endsection
