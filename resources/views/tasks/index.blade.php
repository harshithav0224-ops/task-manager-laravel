<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ace4f1;
            font-family: 'Segoe UI', sans-serif;
        }

        .page-wrapper {
            min-height: 100vh;
            padding-top: 40px;
        }

        .top-bar {
        background: #fff;
        padding: 20px 0px 20px 25px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 10px rgba(0,0,0,0.04);
        }
        

        .task-card {
            border: none;
            border-radius: 20px;
            transition: all 0.2s ease;
            box-shadow: 0 3px 8px rgba(0,0,0,0.05);
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
        }

        .badge-soft {
            background: #fffcfc;
            color: #4f46e5;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
        }

        .btn {
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background: #2563eb;
            color: white;
            
        }

        .btn-outline-success:hover {
            background: #16a34a;
            color: white;
        }

        .btn-outline-danger:hover {
            background: #dc2626;
            color: white;
        }
    </style>
</head>

<body>

<div class="page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">

                <!-- HEADER -->
                <div class="top-bar position-relative text-center mb-4">
                <h4 class="mb-0 fw-semibold">Task Manager</h4>
                <a href="{{ route('tasks.create') }}"
                class="btn btn-primary btn-sm position-absolute top-50 translate-middle-y"
                style="right: 40px;">
                    + Create Task
                </a>
            </div>
                <!-- TASK LIST -->
                @forelse($tasks as $task)
                    <div class="card task-card mb-3">
                        <div class="card-body d-flex justify-content-between align-items-center">

                            <!-- LEFT -->
                            <div>
                                <h6 class="mb-1 fw-semibold">{{ $task->title }}</h6>
                                <small class="text-muted">
                                    {{ $task->description }}
                                </small>

                                <div class="mt-2">
                                    <span class="badge badge-soft">{{ $task->priority }}</span>

                                    @if($task->status == 'Completed')
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </div>
                            </div>

                            <!-- RIGHT ACTIONS -->
                            <div class="d-flex gap-2">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-primary btn-sm">
                                    Edit
                                </a>

                                @if($task->status != 'Completed')
    <form action="{{ route('tasks.complete', $task->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('PATCH')

        <button class="btn btn-outline-success btn-sm">
            Done
        </button>
    </form>
@endif

                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-outline-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted mt-5">
                        No tasks available. Create your first task.
                    </div>
                @endforelse

            </div>
        </div>
    </div>
</div>

</body>
</html>