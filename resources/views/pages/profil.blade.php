
@extends('layouts.dashboard')
@section('content')
<div class="content">
    <div class="page-header">
      <div class="page-title">
        <h4>@lang('label.my_profile')</h4>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div class="profile-set">
          <div class="profile-head"></div>
          <div class="profile-top">
            <div class="profile-content">
              <div class="profile-contentimg">
                <img src="https://gh-academy.ghvcameroon.com/img/profiles/user_profile.png" alt="img" id="blah">

              </div>
              <div class="profile-contentname">
                <h2>Student Farm </h2>
                                <h4>Student</h4>
                              </div>
            </div>

          </div>
        </div>
        <div class="row">
          <div class="col-lg-6 col-sm-12">
            <div class="form-group">
              <label>First Name</label>
              <input type="text" value="Student" readonly="">
            </div>
          </div>
          <div class="col-lg-6 col-sm-12">
            <div class="form-group">
              <label>Last Name</label>
              <input type="text" value="Farm" readonly="">
            </div>
          </div>
          <div class="col-lg-6 col-sm-12">
            <div class="form-group">
              <label>Email</label>
              <input type="text" value="student@gmail.com" readonly="">
            </div>
          </div>
          <div class="col-lg-6 col-sm-12">
            <div class="form-group">
              <label>Phone</label>
              <input type="text" value="677001234" readonly="">
            </div>
          </div>


        </div>
      </div>
    </div>
  </div>
  @stop

