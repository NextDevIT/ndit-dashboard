@php
    $hasNotice = \NextDevIT\NditDashboard\Services\AdminNotice::hasNotice();
@endphp

@if($hasNotice)
    @php
        $message = \NextDevIT\NditDashboard\Services\AdminNotice::getMessage();
        $bgColor = \NextDevIT\NditDashboard\Services\AdminNotice::getBgColor();
        $textColor = \NextDevIT\NditDashboard\Services\AdminNotice::getTextColor();
        $align = \NextDevIT\NditDashboard\Services\AdminNotice::getAlign();
        $height = \NextDevIT\NditDashboard\Services\AdminNotice::getHeight();
        
        $justifyContent = 'flex-start';
        if ($align === 'center') {
            $justifyContent = 'center';
        } elseif ($align === 'right') {
            $justifyContent = 'flex-end';
        }
    @endphp
    <div id="ndit-admin-bar" style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: {{ $height }};
        background-color: {{ $bgColor }};
        color: {{ $textColor }};
        text-align: {{ $align }};
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: {{ $justifyContent }};
        padding: 0 1rem;
        box-sizing: border-box;
    ">
        {!! $message !!}
    </div>
    <style>
        :root {
            --admin-bar-height: {{ $height }};
        }
        .dashboard-layout {
            padding-top: var(--admin-bar-height);
        }
        .sidebar {
            top: var(--admin-bar-height) !important;
            height: calc(100vh - var(--admin-bar-height)) !important;
        }
    </style>
@endif
