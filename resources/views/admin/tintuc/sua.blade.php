@extends('admin.layout.index')
@section('content')
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    Tin tức
                    <small>Sửa</small>
                </h1>
            </div>
            <div class="col-lg-7" style="padding-bottom:120px">
                @if(count($errors) > 0)
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            {{$error}} <br>
                        @endforeach
                    </div>
                @endif
                @if(session('thongbao'))
                    <div class="alert alert-success">
                        {{session('thongbao')}}
                    </div>
                @endif
                <form action="admin/tintuc/sua/{{$tintuc->id}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label>Lựa chọn thể loại</label>
                        <select class="form-control" id="TheLoai">
                            @foreach($theloai as $value)
                                <option value="{{$value->id}}"
                                    @if($idTheLoai == $value->id) selected @endif>
                                    {{$value->Ten}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Lựa chọn loại tin</label>
                        <select class="form-control" name="LoaiTin" id="LoaiTin">
                            @foreach($loaitin as $value)
                                <option value="{{$value->id}}"
                                    @if($idLoaiTin == $value->id) selected @endif>
                                    {{$value->Ten}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tiêu đề</label>
                        <input class="form-control" name="TieuDe" placeholder="Điền tiêu đề" value="{{ $tintuc->TieuDe }}" />
                    </div>
                    <div class="form-group">
                        <label>Tóm tắt</label>
                        <textarea class="form-control" rows="8" name="TomTat">{{ $tintuc->TomTat }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Nội dung</label>
                        <textarea id="demo" class="ckeditor" rows="8" name="NoiDung">{{ $tintuc->NoiDung }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh</label>
                        <img width="100px" src="upload/tintuc/{{$tintuc->Hinh}}">
                        <input class="form-control" type="file" name="Hinh">
                    </div>
                    <div class="form-group">
                        <label>Nổi bật</label>
                        <label class="radio-inline">
                            <input name="NoiBat" value="1" type="radio"
                                @if($tintuc->NoiBat == '1') checked @endif> Có
                        </label>
                        <label class="radio-inline">
                            <input name="NoiBat" value="0" type="radio"
                                @if($tintuc->NoiBat == '0') checked @endif> Không
                        </label>
                    </div>
                    <button type="submit" class="btn btn-default">Sửa</button>
                    <button type="reset" class="btn btn-default">Làm mới</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#TheLoai').change(function() {
            var idTheLoai = $(this).val();
            $.get("admin/ajax/loaitin/" + idTheLoai, function(data) {
                $("#LoaiTin").html(data);
            });
        });
    });
</script>
@endsection