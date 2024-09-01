<div class="card">
    <div class="filter">
        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
            <li class="dropdown-header text-start">
                <h6>Filter</h6>
            </li>

            <li><a class="dropdown-item" href="#">Today</a></li>
            <li><a class="dropdown-item" href="#">This Month</a></li>
            <li><a class="dropdown-item" href="#">This Year</a></li>
        </ul>
    </div>

    <div class="card-body">
        <h5 class="card-title">Recent Activity <span>| Today</span></h5>

        <div class="activity">

            @forelse ($recent_activities as $recent_activity)
                <a href="{{ $recent_activity->redirect_link }}" class="activity-item d-flex text-dark">
                    <div class="activite-label" style="width: 110px">
                        {{ $recent_activity->created_at->DiffForHumans() }} &ensp;
                    </div>
                    <i class='bi bi-circle-fill activity-badge text-primary align-self-start'></i>
                    <div class="activity-content">
                        <b>{{ $recent_activity->updatedBy->first_name . ' ' . $recent_activity->updatedBy->last_name }}</b>
                        {!! $recent_activity->description !!}
                    </div>
                </a>
            @empty
                <p class="text-center py-3">No recent activity found</p>
            @endforelse
        </div>

    </div>
</div>
