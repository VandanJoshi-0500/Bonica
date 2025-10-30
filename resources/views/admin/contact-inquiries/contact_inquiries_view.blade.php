@extends('admin.layouts.app')

@section('content')

<div class="card mt-md-3 mb-3">
    <div class="card-body d-flex align-items-center p-lg-3 p-2 staff_header">
        <div class="pe-4 fs-5">Contact Inquiry Details</div>
        <div class="ms-auto">
            <a href="{{route('admin.contact.inquiries')}}" class="btn gc_btn">Go Back</a>
        </div>
    </div>
</div>
<div class="card mt-3">
    <div class="card-body table-responsive">
        <table id="" class="table table-custom rwd-table example1" style="width:100%">
            <tbody>

            <tr>
                    <th>ID</th>
                    <td>{{$contact_inquiry_details->id}}</td>
            </tr>
            <tr>
                    <th>Date</th>
                    <td>{{$contact_inquiry_details->created_at}}</td>
            </tr>
            <tr>
                    <th>FirstName</th>
                    <td>{{$contact_inquiry_details->firstname}}</td>
            </tr>
            <tr>
                <th>LastName</th>
                <td>{{$contact_inquiry_details->lastname}}</td>
            </tr>
            <tr>
                    <th>Email</th>
                    <td>{{$contact_inquiry_details->email}}</td>
            </tr>
            <tr>
                    <th>Message</th>
                    <td>{{$contact_inquiry_details->message}}</td>
            </tr>


            </tbody>
        </table>
    </div>
</div>
@endsection
