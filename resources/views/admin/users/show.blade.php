@extends('admin.layouts.app')
@section('content')
<div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

  <!-- Header -->
  <div class="row">
    <div class="col-12">
      <div class="card mb-6">
        <div class="user-profile-header-banner">
          <img src="../../assets/img/pages/profile-banner.png" alt="Banner image" class="rounded-top">
        </div>
        <div class="user-profile-header d-flex flex-column flex-lg-row text-sm-start text-center mb-8">
          <div class="flex-shrink-0 mt-1 mx-sm-0 mx-auto">
  @if($user->photo)

              <img src="{{ asset('uploads/'.$user->photo) }}" alt="user image" class="d-block h-auto ms-0 ms-sm-6 rounded-3 user-profile-img">

                            @else
                                <span class="avatar-initial rounded-circle bg-warning">{{ substr($user->name,0,2) }}</span>
                            @endif

          </div>
          <div class="flex-grow-1 mt-3 mt-lg-5">
            <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-4">
              <div class="user-profile-info">
                <h4 class="mb-2 mt-lg-7">{{$user->name}}</h4>
                <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4 mt-4">
                  <li class="list-inline-item"><i class="icon-base bx bx-calendar me-2 align-top"></i><span class="fw-medium">Joined {{$user->created_at->format('d F Y ')}}</span></li>
                </ul>
              </div>
              {{-- <a href="javascript:void(0)" class="btn btn-primary mb-1"> <i class="icon-base bx bx-user-check icon-sm me-2"></i>Connected </a> --}}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--/ Header -->

  <!-- Navbar pills -->
  <div class="row">
    <div class="col-md-12">
      <div class="nav-align-top">
        <ul class="nav nav-pills flex-column flex-sm-row mb-6 gap-sm-0 gap-2">
          <li class="nav-item">
            <a class="nav-link active" href="javascript:void(0);"><i class="icon-base bx bx-user icon-sm me-1_5"></i> Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#followModal" data-type="followers"><i class="icon-base bx bx-group icon-sm me-1_5"></i> Followers</a>
          </li>
          <li class="nav-item">
            <a class="nav-link"  data-bs-toggle="modal" data-bs-target="#followModal" data-type="following"><i class="icon-base bx bx-grid-alt icon-sm me-1_5"></i> Following</a>
          </li>
          {{-- <li class="nav-item">
            <a class="nav-link" href="pages-profile-connections.html"><i class="icon-base bx bx-link icon-sm me-1_5"></i> Connections</a>
          </li> --}}
        </ul>
      </div>
    </div>
  </div>
  <!--/ Navbar pills -->

  <!-- User Profile Content -->
  <div class="row">
    <div class="col-xl-4 col-lg-5 col-md-5">
      <!-- About User -->
      <div class="card mb-6">
        <div class="card-body">
          <small class="card-text text-uppercase text-body-secondary small">About</small>
         <ul class="list-unstyled my-3 py-1">
    <!-- Full Name -->
    <li class="d-flex align-items-center mb-4">
        <i class="icon-base bx bx-user"></i>
        <span class="fw-medium mx-2">Full Name:</span>
        <span>{{ $user->name ?? '-' }}</span>
    </li>

    <!-- Nickname -->
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-user-tag"></i>
        <span class="fw-medium mx-2">Nickname:</span>
        <span>{{ $user->nickname ?? '-' }}</span>
    </li>

    <!-- Phone -->
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-phone"></i>
        <span class="fw-medium mx-2">Phone:</span>
        <span>{{ $user->phone ?? '-' }}</span>
    </li>

    <!-- Gender -->
    <li class="d-flex align-items-center mb-4">
        @if($user->gender == 'male')
            <i class="fas fa-mars"></i>
        @elseif($user->gender == 'female')
            <i class="fas fa-venus"></i>
        @else
            <i class="fas fa-genderless"></i>
        @endif
        <span class="fw-medium mx-2">Gender:</span>
        <span>{{ ucfirst($user->gender ?? '-') }}</span>
    </li>

    <!-- DOB -->
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-birthday-cake"></i>
        <span class="fw-medium mx-2">DOB:</span>
        <span>{{ $user->dob ? $user->dob->format('d F Y') : '-' }}</span>
    </li>

    <!-- Wallet -->
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-wallet"></i>
        <span class="fw-medium mx-2">Wallet:</span>
        <span>₹{{ $user->wallet ?? 0 }}</span>
    </li>

    <!-- Status -->
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-check-circle"></i>
        <span class="fw-medium mx-2">Status:</span>
        <span>
            @if($user->is_blocked)
                Blocked
            @else
                Unblock
            @endif
        </span>
    </li>

    <!-- Role -->
    {{-- <li class="d-flex align-items-center mb-4">
        <i class="fas fa-user-shield"></i>
        <span class="fw-medium mx-2">Role:</span>
        <span>{{ ucfirst($user->role ?? '-') }}</span>
    </li> --}}

    <!-- Languages -->
    {{-- <li class="d-flex align-items-center mb-4">
        <i class="fas fa-language"></i>
        <span class="fw-medium mx-2">Languages:</span>
        <span>
            {{ $user->primary_language ?? '-' }}
            {{ $user->secondary_language ? ', '.$user->secondary_language : '' }}
        </span>
    </li> --}}

    <!-- Online Status -->
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-circle" style="color: {{ $user->is_online ? 'green' : 'red' }};"></i>
        <span class="fw-medium mx-2">Online:</span>
        <span>{{ $user->is_online ? 'Yes' : 'No' }}</span>
    </li>

    <!-- Verification -->
    {{-- <li class="d-flex align-items-center mb-4">
        <i class="fas fa-id-badge"></i>
        <span class="fw-medium mx-2">Audio Verified:</span>
        <span>{{ $user->audio_verify ? 'Yes' : 'No' }}</span>
    </li>
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-camera"></i>
        <span class="fw-medium mx-2">Selfie Verified:</span>
        <span>{{ $user->selfie_verify ? 'Yes' : 'No' }}</span>
    </li> --}}

    <!-- Posts / Reels / Followers -->
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-photo-video"></i>
        <span class="fw-medium mx-2">Posts / Reels:</span>
        <span>{{ $user->posts_count }} / {{ $user->reels_count }}</span>
    </li>
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-users"></i>
        <span class="fw-medium mx-2">Followers / Following:</span>
        <span>{{ $user->followers_count }} / {{ $user->following_count }}</span>
    </li>

    <!-- Total Views / Likes -->
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-eye"></i>
        <span class="fw-medium mx-2">Total Views:</span>
        <span>{{ $user->total_views }}</span>
    </li>
    <li class="d-flex align-items-center mb-4">
        <i class="fas fa-thumbs-up"></i>
        <span class="fw-medium mx-2">Total Likes:</span>
        <span>{{ $user->total_likes }}</span>
    </li>
</ul>

          <small class="card-text text-uppercase text-body-secondary small">Contacts</small>
          <ul class="list-unstyled my-3 py-1">
            <li class="d-flex align-items-center mb-4"><i class="icon-base bx bx-phone"></i><span class="fw-medium mx-2">Contact:</span> <span>(+91) {{$user->phone}}</span></li>
            {{-- <li class="d-flex align-items-center mb-4"><i class="icon-base bx bx-chat"></i><span class="fw-medium mx-2">Skype:</span> <span>john.doe</span></li> --}}
            {{-- <li class="d-flex align-items-center mb-4"><i class="icon-base bx bx-envelope"></i><span class="fw-medium mx-2">Email:</span> <span>john.doe@example.com</span></li> --}}
          </ul>
          {{-- <small class="card-text text-uppercase text-body-secondary small">Teams</small>
          <ul class="list-unstyled mb-0 mt-3 pt-1">
            <li class="d-flex flex-wrap mb-4"><span class="fw-medium me-2">Backend Developer</span><span>(126 Members)</span></li>
            <li class="d-flex flex-wrap"><span class="fw-medium me-2">React Developer</span><span>(98 Members)</span></li>
          </ul> --}}
        </div>
      </div>
      <!--/ About User -->
      <!-- Profile Overview -->
      {{-- <div class="card mb-6">
        <div class="card-body">
          <small class="card-text text-uppercase text-body-secondary small">Overview</small>
          <ul class="list-unstyled mb-0 mt-3 pt-1">
            <li class="d-flex align-items-center mb-4"><i class="icon-base bx bx-check"></i><span class="fw-medium mx-2">Task Compiled:</span> <span>13.5k</span></li>
            <li class="d-flex align-items-center mb-4"><i class="icon-base bx bx-star"></i><span class="fw-medium mx-2">Projects Compiled:</span> <span>146</span></li>
            <li class="d-flex align-items-center"><i class="icon-base bx bx-user"></i><span class="fw-medium mx-2">Connections:</span> <span>897</span></li>
          </ul>
        </div>
      </div> --}}
      <!--/ Profile Overview -->
    </div>
    <div class="col-xl-8 col-lg-7 col-md-7">
      <!-- Activity Timeline -->
     <div class="card card-action mb-6">
    <div class="card-header align-items-center">
        <h5 class="card-action-title mb-0">
            <i class="icon-base bx bx-chat icon-lg text-body me-4"></i>Last 10 Chats
        </h5>
    </div>
    <div class="card-body pt-3">
    <div class="card mb-6">
    <h5 class="card-header">Last 10 Chats</h5>
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Sender</th>
                    <th>Receiver</th>
                    <th>Message</th>
                    {{-- <th>Type</th> --}}
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chats as $chat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $chat->sender->name ?? 'Unknown' }}</td>
                    <td>{{ $chat->receiver->name ?? 'Unknown' }}</td>
                    <td>{{ Str::limit($chat->message, 50) }}</td>
                    {{-- <td>{{ ucfirst($chat->type) }}</td> --}}
                    <td>
                        @if($chat->status == 'sent')
                            <span class="badge bg-secondary">Sent</span>
                        @elseif($chat->status == 'delivered')
                            <span class="badge bg-primary">Delivered</span>
                        @elseif($chat->status == 'read')
                            <span class="badge bg-success">Read</span>
                        @endif
                    </td>
                    <td>{{ $chat->created_at->format('d M Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No chats available.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



    </div>
</div>

      <!--/ Activity Timeline -->
      <div class="row">
  <!-- Followers Table -->
  <div class="col-lg-12 col-xl-6">
    <div class="card mb-6">
      <h5 class="card-header">Followers</h5>
      <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
        <table class="table table-striped table-bordered align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Avatar</th>
              <th>Name</th>
              <th>Followers</th>
            </tr>
          </thead>
          <tbody>
            @forelse($user->followers->take(10) as $follower)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td><img src="{{ $follower->photo ?? 'default-avatar.png' }}" alt="avatar" class="rounded-circle" width="35"></td>
              <td>{{ $follower->name }}</td>
              <td>{{ shortNumber($follower->followers->count() )}}</td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="text-center">No followers yet.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
        @if($user->followers->count() > 5)
        <div class="text-center mt-2">
          <small>Scroll to see more...</small>
        </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Following Table -->
  <div class="col-lg-12 col-xl-6">
    <div class="card mb-6">
      <h5 class="card-header">Following</h5>
      <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
        <table class="table table-striped table-bordered align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Avatar</th>
              <th>Name</th>
              <th>Following</th>
            </tr>
          </thead>
          <tbody>
            @forelse($user->following->take(10) as $follow)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td><img src="{{ $follow->photo ?? 'default-avatar.png' }}" alt="avatar" class="rounded-circle" width="35"></td>
              <td>{{ $follow->name }}</td>
              <td>{{ shortNumber($follow->following->count()) }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="text-center">Not following anyone yet.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
        @if($user->following->count() > 5)
        <div class="text-center mt-2">
          <small>Scroll to see more...</small>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>

      <!-- Projects table -->
    <div class="card mb-6">
  <h5 class="card-header pb-0 text-md-start text-center">Top Posts, Reels & Stories</h5>
  <div class="table-responsive mb-4">
    <table class="table table-striped table-bordered align-middle datatable-user-content">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Thumbnail</th>
          <th>Title / Content</th>
          <th>Type</th>
          <th>Date</th>
          <th>Views</th>
          <th>Likes</th>
          <th>Comments</th>
        </tr>
      </thead>
      <tbody>
        @php
          $allItems = collect()
              ->merge($user->posts ?? collect())
              ->merge($user->reels ?? collect())
              ->merge($user->stories ?? collect());

          // Sort by engagement: views + likes + comments
          $allItems = $allItems->sortByDesc(function($item) {
              $views = $item->view_count ?? 0;
              $likes = $item->likes->count() ?? 0;
              $comments = $item->comments->count() ?? 0;
              return $views + ($likes*3) + ($comments*5); // weighted score
          });
        @endphp

        @forelse($allItems as $item)
          @php
            $views = $item->view_count ?? 0;
            $likes = $item->likes->count() ?? 0;
            $comments = $item->comments->count() ?? 0;

$type=$item->type;
          @endphp

          <tr class="content-row-users-post"
              data-type="{{ $type }}"
              data-title="{{ $item->title ?? Str::limit(strip_tags($item->content ?? ''), 50, '...') }}"
              data-video="{{ $item->video_path ?? '' }}"
              data-image="{{ $item->image_path ?? $item->photo_path ?? '' }}"
              data-text="{{ strip_tags($item->content ?? '') }}">

              <td>{{ $loop->iteration }}</td>
              <td> <img src="{{$item->thumbnail}}" alt="thumbnail"></td>
              <td>{{ $item->title ?? Str::limit(strip_tags($item->content ?? ''), 40, '...') }}</td>
              <td>
                @if($item instanceof \App\Models\Reel)
                  <span class="badge bg-info">Reel</span>
                @elseif($item instanceof \App\Models\Story)
                  <span class="badge bg-warning text-dark">Story</span>
                @else
                  <span class="badge bg-primary">Post</span>
                @endif
              </td>
              <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</td>
              <td>{{ shortNumber($views) }}</td>
              <td>{{ shortNumber($likes) }}</td>
              <td>{{ shortNumber($comments) }}</td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center">No posts, reels, or stories available.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<!-- Modal for content preview -->
<div class="modal fade" id="contentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <video id="modalVideo" class="w-100 rounded" controls style="display:none; max-height:500px;"></video>
        <img id="modalImage" class="img-fluid rounded shadow" style="display:none; max-height:500px;">
        <p id="modalText" class="text-start mt-3" style="display:none;"></p>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<!-- Modal -->
<div class="modal fade" id="followModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="followModalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <!-- Search -->
        <div class="mb-2">
          <input type="text" id="followSearch" class="form-control" placeholder="Search by name...">
        </div>

        <!-- Table with scroll -->
        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
          <table class="table table-striped table-bordered align-middle mb-0">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Avatar</th>
                <th>Name</th>
                <th>Connections</th>
              </tr>
            </thead>
            <tbody id="followModalBody">
              <!-- Filled dynamically via JS -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@section('scripts')
<script>
$(document).ready(function(){
    var allData = { followers: [], following: [] };

    @php
        $followers = $user->followers->map(fn($f) => [
            'name' => $f->name,
            'photo' => $f->photo ?? 'default-avatar.png',
            'connections' => shortNumber($f->followers->count())
        ]);
        $following = $user->following->map(fn($f) => [
            'name' => $f->name,
            'photo' => $f->photo ?? 'default-avatar.png',
            'connections' =>shortNumber( $f->following->count())
        ]);
    @endphp

    allData.followers = @json($followers);
    allData.following = @json($following);

    var currentType = 'followers';

    function renderTable(data) {
        var tbody = $('#followModalBody');
        tbody.empty();
        data.slice(0, 10).forEach(function(user, i) {
            tbody.append(`
                <tr>
                    <td>${i+1}</td>
                    <td><img src="${user.photo}" class="rounded-circle" width="35"></td>
                    <td>${user.name}</td>
                    <td>${user.connections}</td>
                </tr>
            `);
        });
    }

    $('#followModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        currentType = button.data('type');
        $('#followModalTitle').text(currentType.charAt(0).toUpperCase() + currentType.slice(1));
        $('#followSearch').val('');
        renderTable(allData[currentType]);
    });

    $('#followSearch').on('keyup', function() {
        var search = $(this).val().toLowerCase();
        var filtered = allData[currentType].filter(u => u.name.toLowerCase().includes(search));
        renderTable(filtered);
    });
});
</script>


<script>
$(document).ready(function() {

  // Click to open modal
  $('.content-row-users-post').on('click', function() {
    let type = $(this).data('type');
    let title = $(this).data('title');
    let video = $(this).data('video');
    let photo = $(this).data('photo');
    let text = $(this).data('text');
    let image=$(this).data('image');

    $('#modalTitle').text(title);
    $('#modalVideo, #modalImage, #modalText').hide().attr('src', '');
// alert(image);
// console.log(image);
    if (type === 'video' && video) {
      $('#modalVideo').attr('src', video).fadeIn();
    } else if (type == 'photo' && image) {
            // console.log('hi');
      $('#modalImage').attr('src', image).fadeIn();
    } else if (type === 'text' && text) {
      $('#modalText').text(text).fadeIn();
    }

    $('#contentModal').modal('show');
  });

});
</script>
@endsection






      <!--/ Projects table -->
    </div>
  </div>
  <!--/ User Profile Content -->

        </div>
        <!-- / Content -->







        <div class="content-backdrop fade"></div>
      </div>
@endsection
