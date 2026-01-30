@extends('Agent.common.app')
@section('main')


<style>
    /* =====================================================
 🌌 PROFILE PAGE – SUPER DARK GLASS THEME
===================================================== */

/* ===============================
 PROFILE CARDS
=============================== */
.page-content .card {
  background: linear-gradient(
    135deg,
    rgba(15,23,42,.9),
    rgba(2,6,23,.85)
  ) !important;
  border-radius: 22px;
  border: 1px solid rgba(255,255,255,.08);
  backdrop-filter: blur(18px);
  box-shadow: 0 30px 90px rgba(0,0,0,.6);
}

/* ===============================
 PROFILE IMAGE + EDIT BUTTON
=============================== */
.page-content .rounded-circle {
  background: linear-gradient(135deg,#6366f1,#a855f7) !important;
  padding: 3px !important;
}

.page-content .btn i {
  color: #ffffff;
}

.page-content .btn:not(.btn-primary):not(.btn-secondary) {
  background: rgba(99,102,241,.25);
  border: none;
  border-radius: 50%;
  box-shadow: 0 8px 25px rgba(99,102,241,.35);
}

/* ===============================
 LEFT LABELS
=============================== */
.page-content h6 {
  color: #c7d2fe !important;
  font-weight: 500;
}

/* ===============================
 INPUTS + FILE INPUTS
=============================== */
.page-content .form-control {
  background: rgba(255,255,255,.08) !important;
  border: 1px solid rgba(255,255,255,.14);
  color: #ffffff !important;
  border-radius: 14px;
}

.page-content .form-control::placeholder {
  color: #9ca3af;
}

.page-content .form-control:focus {
  background: rgba(255,255,255,.12);
  border-color: #6366f1;
  box-shadow: 0 0 0 2px rgba(99,102,241,.35);
}

/* READONLY INPUTS */
.page-content .form-control[readonly] {
  background: rgba(255,255,255,.05) !important;
  color: #cbd5f5 !important;
}

/* FILE INPUT BUTTON FIX */
.page-content input[type="file"]::file-selector-button {
  background: linear-gradient(135deg,#6366f1,#a855f7);
  border: none;
  color: #fff;
  padding: 6px 14px;
  border-radius: 10px;
  margin-right: 10px;
}

/* ===============================
 SAVE / ACTION BUTTON
=============================== */
.page-content .btn-primary {
  background: linear-gradient(135deg,#6366f1,#a855f7);
  border: none;
  border-radius: 14px;
  padding: 8px 22px;
  box-shadow: 0 12px 35px rgba(99,102,241,.45);
}

.page-content .btn-primary:hover {
  transform: translateY(-1px);
  box-shadow: 0 18px 45px rgba(168,85,247,.6);
}

/* ===============================
 MODAL – EDIT PROFILE
=============================== */
.modal-content {
  background: linear-gradient(
    135deg,
    rgba(15,23,42,.95),
    rgba(2,6,23,.95)
  );
  border-radius: 20px;
  border: 1px solid rgba(255,255,255,.12);
  backdrop-filter: blur(16px);
  color: #ffffff;
}

.modal-header,
.modal-footer {
  border-color: rgba(255,255,255,.12);
}

.modal-title {
  color: #ffffff;
}

.btn-close {
  filter: invert(1);
}


/* =====================================
 🔥 PROFILE PAGE – FINAL POLISH
===================================== */

/* PAGE LAYOUT BALANCE */
.page-content .row {
  align-items: stretch;
}

/* LEFT PROFILE CARD */
.page-content .col-lg-4 .card {
  height: 100%;
  padding: 26px 20px;
}

/* PROFILE IMAGE CENTER + DEPTH */
.page-content .rounded-circle {
  box-shadow:
    0 0 0 4px rgba(99,102,241,.25),
    0 15px 40px rgba(0,0,0,.6);
}

/* EDIT ICON FIX */
.page-content .btn i.lni-pencil {
  font-size: 18px;
}

.page-content .btn {
  margin-top: 10px;
}

/* AGENT TEXT */
.page-content .card-body h4 {
  margin-top: 14px;
  font-weight: 600;
}

.page-content .card-body p {
  font-size: 13px;
  letter-spacing: .3px;
}

/* RIGHT FORM CARD */
.page-content .col-lg-8 .card {
  padding: 30px 34px;
}

/* FORM ROW SPACING */
.page-content .row.mb-3 {
  align-items: center;
  margin-bottom: 18px !important;
}

/* LEFT LABEL COLUMN */
.page-content .col-sm-3 h6 {
  font-size: 14px;
  font-weight: 500;
  color: #c7d2fe !important;
}

/* INPUT HEIGHT + ALIGNMENT */
.page-content .form-control {
  height: 42px;
  padding: 8px 14px;
  font-size: 14px;
}

/* FILE INPUT ALIGN */
.page-content input[type="file"] {
  padding: 6px;
}

/* SAVE BUTTON POSITION */
.page-content .btn-primary {
  min-width: 120px;
}

/* MODAL CENTER LOOK */
.modal-dialog {
  margin-top: 12vh;
}

/* BREADCRUMB SOFT */
.page-breadcrumb {
  opacity: .9;
}

/* MOBILE FIXES */
@media (max-width: 992px) {
  .page-content .col-lg-4 {
    margin-bottom: 20px;
  }

  .page-content .col-lg-8 .card {
    padding: 24px 20px;
  }

  .page-content .col-sm-3 {
    margin-bottom: 6px;
  }
}

@media (max-width: 576px) {
  .page-content .form-control {
    height: 40px;
    font-size: 13px;
  }

  .page-content .btn-primary {
    width: 100%;
  }
}

</style>
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">User Profile</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">User Profile</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="container">
            <div class="main-body">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex flex-column align-items-center text-center">
                                    @if(empty($user->image))
							    @if(!empty(session('agent_gender')) && session('agent_gender')==1)
							     <img src="{{asset('Agent/assets/images/avatars/avatar-1.png')}}"alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
							    @else
							     <img src="{{asset('Agent/assets/images/avatars/avatar-2.png')}}"alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
							   @endif
							@else
							<img src="{{asset($user->image)}}" alt="Admin" class="rounded-circle p-1 bg-primary" width="110" height="110">
							@endif
                            <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="lni lni-pencil" style="margin-top: 5px"></i></button>
                            
                                    <div class="mt-3">
                                        <h4>{{session('agent_alise_name')}}</h4>
                                        <p class="text-secondary mb-1">Agent</p>
                                        <p class="text-muted font-size-sm"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="card">
                            <form action="{{route('agent.update_identety_ajent')}}" method="post" enctype="multipart/form-data">
                                @csrf
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Full Name</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="{{$user->name}}" readonly/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Alias Name</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="{{session('agent_alise_name')}}" readonly/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Email</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="{{$user->email}}" readonly/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Phone</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="{{$user->phone}}" readonly/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Aadhar Card </h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="file" class="form-control" name="aadhar" value="" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Pan Card</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="file" class="form-control" name="pan" value="" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Marksheet 10th/12th</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="file" class="form-control" name="marksheet" value="" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Resume</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="file" class="form-control" name="resume" value="" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-9 text-secondary">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
               <!-- Modal -->
										<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
											<div class="modal-dialog">
												<div class="modal-content">
													<div class="modal-header">
														<h5 class="modal-title" id="exampleModalLabel">Edit Profile</h5>
														<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
													</div>
													<div class="modal-body">
                                                        <form action="{{ route('update_profile_pic') }}" method="post"
                                                        enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="row mb-3">
                                                            <div class="col-sm-3">
                                                                <h6 class="mb-0">profile Picture</h6>
                                                            </div>
                                                            <div class="col-sm-9 text-secondary">
                                                                <input type="file" class="form-control"
                                                                    name="img" required>
                                                            </div>
                                                        </div>
                                                    </div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
														<button type="submit" class="btn btn-primary">Save changes</button>
													</div>
                                                </form>
												</div>
											</div>
										</div>
            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
@endsection