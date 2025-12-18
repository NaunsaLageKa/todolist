<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student To-Do List</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0f0f12;
            --bg-secondary: #18181f;
            --bg-card: #1e1e26;
            --bg-input: #252530;
            --accent-coral: #ff6b6b;
            --accent-mint: #4ecdc4;
            --accent-gold: #ffd93d;
            --text-primary: #f5f5f7;
            --text-secondary: #9898a3;
            --text-muted: #5c5c6d;
            --border-subtle: rgba(255,255,255,0.08);
            --shadow-glow: 0 0 60px rgba(78, 205, 196, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg-primary);
            min-height: 100vh;
            color: var(--text-primary);
            background-image: 
                radial-gradient(ellipse 80% 50% at 50% -20%, rgba(78, 205, 196, 0.15), transparent),
                radial-gradient(ellipse 60% 40% at 100% 0%, rgba(255, 107, 107, 0.1), transparent);
        }

        .container {
            max-width: 680px;
            margin: 0 auto;
            padding: 60px 24px;
        }

        .header {
            text-align: center;
            margin-bottom: 48px;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--text-primary) 0%, var(--text-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        .alert {
            background: var(--bg-card);
            border: 1px solid var(--accent-mint);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        .alert-text {
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .add-task-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 32px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.2);
        }

        .add-task-card h2 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .add-task-card h2 span {
            color: var(--accent-gold);
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-input {
            width: 100%;
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 1rem;
            color: var(--text-primary);
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-mint);
            box-shadow: 0 0 0 3px rgba(78, 205, 196, 0.15);
        }

        .form-input::placeholder {
            color: var(--text-muted);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 100px;
        }

        .btn-add {
            width: 100%;
            background: linear-gradient(135deg, var(--accent-mint), #3db9b1);
            border: none;
            border-radius: 12px;
            padding: 16px 24px;
            font-size: 1rem;
            font-weight: 600;
            color: var(--bg-primary);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: inherit;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(78, 205, 196, 0.3);
        }

        .btn-add:active {
            transform: translateY(0);
        }

        .tasks-section h2 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .task-count {
            background: var(--bg-input);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .tasks-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .task-item {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 20px 24px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: all 0.2s ease;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .task-item:hover {
            border-color: rgba(255,255,255,0.15);
            transform: translateX(4px);
        }

        .task-number {
            width: 32px;
            height: 32px;
            background: var(--bg-input);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .task-content {
            flex: 1;
            min-width: 0;
        }

        .task-name {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
            word-wrap: break-word;
        }

        .task-description {
            font-size: 0.9rem;
            color: var(--text-secondary);
            line-height: 1.5;
            word-wrap: break-word;
        }

        .task-meta {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 8px;
            font-family: 'JetBrains Mono', monospace;
        }

        .btn-delete {
            background: transparent;
            border: 1px solid rgba(255, 107, 107, 0.3);
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--accent-coral);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .btn-delete:hover {
            background: rgba(255, 107, 107, 0.15);
            border-color: var(--accent-coral);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--bg-card);
            border: 1px dashed var(--border-subtle);
            border-radius: 20px;
        }

        .empty-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .empty-text {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .error-message {
            color: var(--accent-coral);
            font-size: 0.85rem;
            margin-top: 6px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 40px 16px;
            }

            .header h1 {
                font-size: 2rem;
            }

            .add-task-card {
                padding: 20px;
            }

            .task-item {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Student To-Do List</h1>
            <p>Track your tasks and deadlines</p>
        </header>

        @if(session('success'))
            <div class="alert">
                <span class="alert-text">{{ session('success') }}</span>
            </div>
        @endif

        <div class="add-task-card">
            <h2>Add New Task</h2>
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">Task Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input" 
                        placeholder="e.g., Complete math homework"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="description">Description (Optional)</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        class="form-input" 
                        placeholder="Add any additional details about this task..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="btn-add">Add Task</button>
            </form>
        </div>

        <section class="tasks-section">
            <h2>
                Your Tasks 
                <span class="task-count">{{ $tasks->count() }} {{ $tasks->count() === 1 ? 'task' : 'tasks' }}</span>
            </h2>

            @if($tasks->isEmpty())
                <div class="empty-state">
                    <h3 class="empty-title">No tasks yet</h3>
                    <p class="empty-text">Add your first task above to get started!</p>
                </div>
            @else
                <div class="tasks-list">
                    @foreach($tasks as $index => $task)
                        <div class="task-item">
                            <div class="task-number">{{ $index + 1 }}</div>
                            <div class="task-content">
                                <div class="task-name">{{ $task->name }}</div>
                                @if($task->description)
                                    <div class="task-description">{{ $task->description }}</div>
                                @endif
                                <div class="task-meta">Added {{ $task->created_at->diffForHumans() }}</div>
                            </div>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" title="Delete task">Delete</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</body>
</html>

