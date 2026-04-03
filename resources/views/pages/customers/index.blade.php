<x-app-layout>
    <x-slot name="header">
        {{ __('Manage Customer') }}
    </x-slot>
    <x-slot name="subheader">
        {{ __('You can manage your customer and register new customer here.') }}
    </x-slot>

    <div class="nk-block">
        <div class="row g-gs    ">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-inner">
                        <span style="float: right">
                            <button class="btn btn-primary btn-round" data-bs-toggle="modal"
                                data-bs-target="#registration">
                                <em class="icon ni ni-plus-circle"></em>
                                Register New Customer
                            </button>
                        </span>
                        <table class="table table-bordered table-hover datatable-init">
                            <thead class="">
                                <th width="20">#</th>
                                <th>Customer Name</th>
                                <th>Phone Number</th>
                                <th>Email Address</th>
                                <th>Complete Address</th>
                                <th width="100" class="text-center">action</th>
                            </thead>
                            <tbody>
                                @foreach ($customers as $item)
                                    <tr style="cursor: pointer;">
                                        <td>{{ $loop->iteration }}.</td>
                                        <td>{{ $item->cus_first_name }} {{ $item->cus_last_name }}</td>
                                        <td>{{ $item->cus_phone_number }}</td>
                                        <td>{{ $item->cus_email }}</td>
                                        <td>{{ $item->cus_brgy }}, {{ $item->cus_citymun }}, {{ $item->cus_province }},
                                            {{ $item->cus_postal_code }}, {{ $item->cus_country }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-block btn-light bg-white text-dark">
                                                <em class="icon ni ni-edit"></em>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" tabindex="-1" role="dialog" id="registration">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <a href="#" class="close" data-bs-dismiss="modal">
                        <em class="icon ni ni-cross-sm"></em>
                    </a>
                    <div class="modal-body">
                        <h1 class="nk-block-title page-title text-2xl">
                            Personal Information
                        </h1>
                        <p>You can create new customer to monitor</p>
                        <hr class="mt-2 mb-2">
                        <form action="{{ route('customer.save') }}" method="POST">
                            @csrf
                            {{-- First Name --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_fn" class="form-label">
                                            First Name <b class="text-danger">*</b>
                                        </label>
                                        <span class="form-note">
                                            Specify the First Name here.
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="form-control-wrap">
                                        <div class="form-icon form-icon-right">
                                            <em class="icon ni ni-info"></em>
                                        </div>
                                        <input type="text" class="form-control" id="inp_fn" name="inp_fn"
                                            placeholder="Enter First Name here..." required>
                                    </div>
                                </div>
                            </div>

                            {{-- Last Name --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_ln" class="form-label">
                                            Last Name <b class="text-danger">*</b>
                                        </label>
                                        <span class="form-note">
                                            Specify the Last Name here.
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="form-control-wrap">
                                        <div class="form-icon form-icon-right">
                                            <em class="icon ni ni-info"></em>
                                        </div>
                                        <input type="text" class="form-control" id="inp_ln" name="inp_ln"
                                            placeholder="Enter Last Name here..." required>
                                    </div>
                                </div>
                            </div>

                            {{-- Email Address --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_email" class="form-label">
                                            Email Address <b class="text-danger">*</b>
                                        </label>
                                        <span class="form-note">
                                            Specify the Email Address here.
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="form-control-wrap">
                                        <div class="form-icon form-icon-right">
                                            <em class="icon ni ni-mail"></em>
                                        </div>
                                        <input type="email" class="form-control" id="inp_email" name="inp_email"
                                            placeholder="Enter Email Address here..." required>
                                    </div>
                                </div>
                            </div>

                            {{-- Phone Number --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_phone" class="form-label">
                                            Phone Number
                                        </label>
                                        <span class="form-note">
                                            Specify the Phone Number here.
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="form-control-wrap">
                                        <div class="form-icon form-icon-right">
                                            <em class="icon ni ni-call"></em>
                                        </div>
                                        <input type="text" class="form-control" id="inp_phone" name="inp_phone"
                                            placeholder="Enter Phone Number here...">
                                    </div>
                                </div>
                            </div>

                            {{-- Gender --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_gender" class="form-label">Gender <b
                                                class="text-danger">*</b></label>
                                        <span class="form-note">Specify the Gender here,</span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <select required class="form-select">
                                        <option value="" class="" data-select2-id="3"
                                            style="text-transform: uppercase !important;">
                                            - SELECT GENDER -
                                        </option>
                                        <option value="" data-select2-id="16">Male</option>
                                        <option value="" data-select2-id="16">Female</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Region --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_region" class="form-label">Region <b
                                                class="text-danger">*</b></label>
                                        <span class="form-note">Specify the Region here,</span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <select required class="form-select" name="inp_region" id="inp_region"
                                        onclick="get_province(this.value)">
                                        <option value="" class="" data-select2-id="3">
                                            - SELECT REGION -
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- Province --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_province" class="form-label">Province <b
                                                class="text-danger">*</b></label>
                                        <span class="form-note">Specify the Province here,</span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <select required class="form-select" name="inp_province" id="inp_province"
                                        onclick="get_citymun(this.value)">
                                        <option value="" class="" data-select2-id="3">
                                            - SELECT PROVINCE -
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- Citymun --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_citymun" class="form-label">City/Municipality <b
                                                class="text-danger">*</b></label>
                                        <span class="form-note">Specify the City/Municipality here,</span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <select required class="form-select" name="inp_citymun" id="inp_citymun"
                                        onclick="get_brgy(this.value); get_postal_code(this.value);">
                                        <option value="" class="" data-select2-id="3">
                                            - SELECT CITY/MUNICIPALITY -
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- BRGY --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_brgy" class="form-label">Barangay <b
                                                class="text-danger">*</b></label>
                                        <span class="form-note">Specify the Barangay here,</span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <select class="form-select" name="inp_brgy" id="inp_brgy" required>
                                        <option value="" class="" data-select2-id="3">
                                            - SELECT BARANGAY -
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- Postal Code --}}
                            <div class="row mt-2 align-center">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="inp_postal" class="form-label">
                                            Postal Code <b class="text-danger">*</b>
                                        </label>
                                        <span class="form-note">
                                            Specify the Postal Code here.
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-9">
                                    <div class="form-control-wrap">
                                        <div class="form-icon form-icon-right">
                                            <em class="icon ni ni-info"></em>
                                        </div>
                                        <input type="number" class="form-control" id="inp_postal" name="inp_postal"
                                            placeholder="Enter Postal Code here..." required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-5"></div>
                            <div class="col-lg-7" style="float: right;">
                                <hr class="mt-3 mb-3">
                            </div>

                            {{-- Submit Button --}}
                            <div class="col-lg-5"></div>
                            <div class="col-lg-7 justify-end" style="float:right;">
                                <hr>
                                <button type="reset" class="btn btn-light bg-white mx-3">
                                    <em class="icon ni ni-repeat"></em>&ensp;
                                    Reset
                                </button>
                                <button class="btn btn-light btn-white" type="submit">
                                    <em class="icon ni ni-save"></em>&ensp;
                                    Submit Record
                                </button>
                            </div>
                        </form>
                        </di>
                    </div>
                </div>
            </div>
        </div>

        @include('pages.customers.address')
</x-app-layout>
