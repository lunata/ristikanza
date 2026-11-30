{{ html()->form('GET', route($route))->open(); }}

<div class="row map-search-row">
    <div class="map-search-col">
        @include('includes.formitem._SELECT2',
                ['name' => 'search_region',
                 'values' => $form_values['region_values'],
                 'value' => $url_args['search_region'] ?? [],
                 'title' => trans('text.region'),
                 'class'=>'select-region form-control'
        ])
    </div>
    <div class="map-search-col">
        @include('includes.formitem._SELECT2',
                ['name' => 'search_district',
                 'values' => $form_values['district_values'],
                 'value' => $url_args['search_district'] ?? [],
                 'title' => trans('text.district'),
                 'class'=>'select-district form-control'
        ])
    </div>
    <div class="map-search-col">
        @include('includes.formitem._SELECT2',
                ['name' => 'search_topic',
                 'values' => $form_values['topic_values'],
                 'value' => $url_args['search_topic'] ?? [],
                 'title' => trans('text.topic'),
                 'class'=>'select-topic form-control'
        ])
    </div>
    <div class="map-search-actions">
        <a href="{{ route(request()->route()->getName()) }}" class="btn btn-grey btn-default btn-clear">
            {{ __('messages.clear') }}
        </a>
        <input type="submit" class="btn btn-primary btn-default" value="{{ __('messages.view') }}">
    </div>
</div>
{{ html()->form()->close() }}
