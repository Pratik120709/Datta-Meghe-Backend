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
                            <h4 class="fs-18 fw-medium m-0">Admin Dashboard</h4>
                        </div>
                    </div>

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

          
        </div>
        
@endsection


