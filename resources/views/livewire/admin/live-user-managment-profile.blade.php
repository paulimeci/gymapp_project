<div>



            <div class="main-content-container overflow-hidden">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <h3 class="mb-0">My Profile</h3>

                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb align-items-center mb-0 lh-1">
                            <li class="breadcrumb-item">
                                <a href="#" class="d-flex align-items-center text-decoration-none">
                                    <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                                    <span class="text-secondary fw-medium hover">Dashboard</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <span class="fw-medium">My Profile</span>
                            </li>
                        </ol>
                    </nav>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="card bg-primary border-0 rounded-3 welcome-box style-two mb-4 position-relative">
                            <div class="card-body py-38 px-4">
                                <div class="mb-5">
                                    <h3 class="text-white fw-semibold">Welcome Back, <span class="text-danger-div">{{Auth::user()->name}}!</span></h3>
                                    <p class="text-light">Your progress this week is Awesome.</p>
                                </div>

                                <div class="d-flex align-items-center flex-wrap gap-4 gap-xxl-5">
                                    <div class="d-flex align-items-center welcome-status-item style-two">
                                        <div class="flex-shrink-0">
                                            <i class="material-symbols-outlined">airplay</i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="text-white fw-semibold mb-0 fs-16">75h</h5>
                                            <p class="text-light">Hours Spent</p>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center welcome-status-item style-two">
                                        <div class="flex-shrink-0">
                                            <i class="material-symbols-outlined icon-bg two">local_library</i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="text-white fw-semibold mb-0 fs-16">15</h5>
                                            <p class="text-light">Course Completed</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <img src="{{asset('assets/images/welcome-2.gif')}}" class="welcome-2 d-none d-sm-block" alt="welcome">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="row justify-content-center">
                            <div class="col-lg-4 col-sm-4">
                                <div class="card bg-white border-0 rounded-3 mb-4">
                                    <div class="card-body p-4">
                                        <span>Total Projects</span>
                                        <h3 class="mb-0 fs-20">22.5k+</h3>
                                        <div class="py-3">
                                            <div class="wh-77 lh-97 text-center m-auto bg-primary bg-opacity-25 rounded-circle">
                                                <i class="material-symbols-outlined fs-32 text-primary">auto_stories</i>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fs-12">This Month</span>
                                            <i class="material-symbols-outlined text-success">timeline</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-4">
                                <div class="card bg-white border-0 rounded-3 mb-4">
                                    <div class="card-body p-4">
                                        <span>Total Orders</span>
                                        <h3 class="mb-0 fs-20">25k+</h3>
                                        <div class="py-3">
                                            <div class="wh-77 lh-97 text-center m-auto bg-primary-div bg-opacity-25 rounded-circle">
                                                <i class="material-symbols-outlined fs-32 text-primary-div">orders</i>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fs-12">This Month</span>
                                            <i class="material-symbols-outlined text-danger">trending_down</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-4">
                                <div class="card bg-white border-0 rounded-3 mb-4">
                                    <div class="card-body p-4">
                                        <span>Total Revenue</span>
                                        <h3 class="mb-0 fs-20">$34.5m+</h3>
                                        <div class="py-3">
                                            <div class="wh-77 lh-97 text-center m-auto bg-danger bg-opacity-25 rounded-circle">
                                                <i class="material-symbols-outlined fs-32 text-danger">payments</i>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fs-12">This Month</span>
                                            <i class="material-symbols-outlined text-success">trending_up</i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xxl-3">
                        <div class="row">

                            <div class="col-xxl-12 col-md-6 col-lg-4">
                                <div class="card bg-white border-0 rounded-3 mb-4">
                                    <div class="card-body p-4">
                                        <h3 class="mb-3 mb-lg-4">Profile Information</h3>
                                        <ul class="ps-0 mb-0 list-unstyled">
                                            <li class="d-flex align-items-center mb-2 pb-1">
                                                <span>User ID:</span>
                                                <span class="text-secondary fw-medium ms-1">7001</span>
                                            </li>
                                            <li class="d-flex align-items-center mb-2 pb-1">
                                                <span>Full Name:</span>
                                                <span class="text-secondary fw-medium ms-1">Olivia John</span>
                                            </li>
                                            <li class="d-flex align-items-center mb-2 pb-1">
                                                <span>Email:</span>
                                                <span class="text-secondary fw-medium ms-1">olivia@trezo.com</span>
                                            </li>
                                            <li class="d-flex align-items-center mb-2 pb-1">
                                                <span>Role:</span>
                                                <span class="text-secondary fw-medium ms-1">Administrator</span>
                                            </li>
                                            <li class="d-flex align-items-center mb-2 pb-1">
                                                <span>Location:</span>
                                                <span class="text-secondary fw-medium ms-1">New York, USA</span>
                                            </li>
                                            <li class="d-flex align-items-center">
                                                <span>Join Date:</span>
                                                <span class="text-secondary fw-medium ms-1">10 May 2022</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-xxl-9">
                        <div class="card bg-white border-0 rounded-3 mb-4">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3 mb-lg-4">
                                    <h3 class="mb-0">Project Analysis</h3>
                                    <select class="form-select month-select form-control p-0 h-auto border-0 w-90" style="background-position: right 0 center;" aria-label="Default select example">
                                        <option selected>Last 7 Days</option>
                                        <option value="1">This Month</option>
                                        <option value="2">This Year</option>
                                    </select>
                                </div>

                                <div id="project_analysis2"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="flex-grow-1"></div>



</div>
