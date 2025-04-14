@extends('layouts.base')
@php($certification = $data['CertificationShowData']->result)
@php($title = $certification->enrollment->entity->title .' > '.$certification->enrollment->user->full_name)
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.product.certification.list') => 'مدارک', $title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">{{ $title }}</span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" method="post"
                  action="{{ safe_route('lms.product.api.admin.v3.certification.update', ['id' => $certification->id]) }}"
                  data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                @method('put')

                <div class="row">
                    <div class="col-12">
                        <div class="input-group">
                            <label>نوع مدرک:</label>
                            @foreach($data['CertificationPrepareFormData']->result->type as $case)
                                <label class="btn">
                                    <input type="radio" name="type" value="{{ $case->value }}" class="input-alternative"
                                        {{ $certification->type->value === $case->value ? 'checked' : '' }}>
                                    <span>{{ $case->to_persian }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="input-group">
                            <label>سطح:</label>
                            @foreach($data['CertificationPrepareFormData']->result->level as $case)
                                <label class="btn">
                                    <input type="radio" name="level" value="{{ $case->value }}" class="input-alternative"
                                            {{ $certification->level->value === $case->value ? 'checked' : '' }}>
                                    <span>{{ $case->to_persian }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="input-group">
                            <label>طول دوره(به ساعت):</label>
                            <input type="number" name="duration_hours" placeholder="مثلا: 80" value="{{ $certification->duration_hours }}">
                        </div>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-primary w-100">
                            ویرایش
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
