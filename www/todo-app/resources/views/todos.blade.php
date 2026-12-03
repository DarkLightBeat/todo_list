/* Just copy the design in my previous work lol */

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&family=Rajdhani:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <style>
        /* ── VARIABLES (same as ALD1) ── */
        :root {
            --neon-red: #ff003c;
            --dark-red: #8a0020;
            --carbon-black: #0a0a0a;
            --panel-gray: #141414;
            --speed-silver: #e0e0e0;
            --text-dim: #888;
        }

        /* ── RESET & BASE ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            background-color: #050505;
            font-family: 'Rajdhani', sans-serif;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        @keyframes pulse {
            0%   { opacity: 1;   box-shadow: 0 0 5px var(--neon-red); }
            50%  { opacity: 0.3; box-shadow: 0 0 0 var(--neon-red); }
            100% { opacity: 1;   box-shadow: 0 0 5px var(--neon-red); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── NAVBAR ── */
        .dashboard-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--carbon-black);
            padding: 15px 40px;
            border-bottom: 2px solid var(--neon-red);
            box-shadow: 0 5px 20px rgba(255, 0, 60, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .nav-logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -1px;
            transform: skew(-10deg);
        }
        .nav-logo .todo { color: white; }
        .nav-logo .list { color: var(--neon-red); }
        .nav-logo .tag {
            background: var(--neon-red);
            color: white;
            padding: 2px 8px;
            margin-left: 5px;
        }
        .status-box {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.7rem;
            color: #777;
            border: 1px solid #333;
            padding: 5px 15px;
            background: #000;
            transform: skew(-10deg);
        }
        .pulse-red {
            width: 8px;
            height: 8px;
            background-color: var(--neon-red);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--neon-red);
            animation: pulse 1.5s infinite;
        }

        /* ── HERO ── */
        .hero-section {
            padding: 70px 20px 40px;
            text-align: center;
            background: linear-gradient(to bottom, rgba(255, 0, 60, 0.08), #050505);
        }
        .hero-content { transform: skew(-5deg); }
        .sub-title {
            color: var(--neon-red);
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 4px;
            font-size: 1rem;
        }
        .main-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5rem;
            margin: 10px 0;
            text-transform: uppercase;
            line-height: 1;
        }
        .neon-text {
            color: transparent;
            -webkit-text-stroke: 2px var(--neon-red);
            text-shadow: 0 0 20px rgba(255, 0, 60, 0.5);
        }

        /* ── MAIN ── */
        .container { width: 100%; max-width: 700px; margin: 0 auto; padding: 20px 20px 60px; flex: 1; }
        .section-header {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.6rem;
            margin-bottom: 30px;
            border-left: 5px solid var(--neon-red);
            padding-left: 20px;
        }
        .red-slash { color: var(--neon-red); }

        /* ── FORM ── */
        .todo-form { display: flex; gap: 12px; margin-bottom: 35px; }
        .todo-form input {
            flex: 1;
            padding: 14px 16px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.1rem;
            color: white;
            background: var(--panel-gray);
            border: 1px solid #333;
            outline: none;
            transition: 0.3s;
        }
        .todo-form input::placeholder { color: var(--text-dim); }
        .todo-form input:focus {
            border-color: var(--neon-red);
            box-shadow: 0 0 20px rgba(255, 0, 60, 0.2);
        }
        .cta-btn {
            background: var(--neon-red);
            color: white;
            border: 1px solid var(--neon-red);
            padding: 12px 32px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            font-size: 0.95rem;
            transform: skew(-15deg);
            cursor: pointer;
            transition: 0.3s;
        }
        .cta-btn:hover {
            background: transparent;
            color: var(--neon-red);
            box-shadow: 0 0 20px var(--neon-red);
        }

        /* ── LIST ── */
        .todo-list { list-style: none; display: flex; flex-direction: column; gap: 12px; }
        .todo-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            background: var(--panel-gray);
            border: 1px solid #333;
            transition: border-color 0.4s ease, box-shadow 0.4s ease, transform 0.3s ease;
            animation: fadeInUp 0.4s ease;
        }
        .todo-item:hover {
            border-color: var(--neon-red);
            box-shadow: 0 0 30px rgba(255, 0, 60, 0.2);
            transform: translateY(-2px);
        }
        .todo-left { display: flex; align-items: center; gap: 14px; }
        .todo-left input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: var(--neon-red);
            cursor: pointer;
        }
        .todo-title { font-size: 1.2rem; font-weight: 600; color: var(--speed-silver); }
        .completed { text-decoration: line-through; color: #666; }

        .delete-btn {
            background: transparent;
            border: 1px solid #333;
            color: var(--speed-silver);
            padding: 8px 18px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
        }
        .delete-btn:hover {
            background: var(--neon-red);
            border-color: var(--neon-red);
            color: white;
            box-shadow: 0 0 20px rgba(255, 0, 60, 0.3);
        }

        .empty {
            text-align: center;
            padding: 40px 0;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.85rem;
            letter-spacing: 2px;
            color: var(--text-dim);
        }

        /* ── FOOTER ── */
        .footer {
            background: var(--carbon-black);
            border-top: 2px solid var(--neon-red);
            padding: 25px 40px;
            text-align: center;
            box-shadow: inset 0 5px 20px rgba(255, 0, 60, 0.1);
        }
        .footer-credit {
            font-family: 'Orbitron', sans-serif;
            font-size: 0.75rem;
            color: #666;
            letter-spacing: 1px;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 600px) {
            .dashboard-nav { padding: 15px 20px; }
            .main-title { font-size: 2.2rem; }
            .todo-form { flex-direction: column; }
            .cta-btn { transform: none; }
        }
    </style>
</head>
<body>
    <div id="app"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };

        function App() {
            const [todos, setTodos] = useState([]);
            const [newTitle, setNewTitle] = useState('');

            useEffect(() => {
                fetchTodos();
            }, []);

            async function fetchTodos() {
                const res = await fetch('/api/todos');
                setTodos(await res.json());
            }

            async function addTodo(e) {
                e.preventDefault();
                if (!newTitle.trim()) return;
                const res = await fetch('/api/todos', {
                    method: 'POST',
                    headers: headers,
                    body: JSON.stringify({ title: newTitle }),
                });
                if (res.ok) {
                    const item = await res.json();
                    setTodos([item, ...todos]);
                    setNewTitle('');
                }
            }

            async function toggleTodo(todo) {
                const res = await fetch(`/api/todos/${todo.id}`, {
                    method: 'PATCH',
                    headers: headers,
                    body: JSON.stringify({ is_completed: !todo.is_completed }),
                });
                if (res.ok) {
                    const updated = await res.json();
                    setTodos(todos.map(t => t.id === todo.id ? { ...t, is_completed: updated.is_completed } : t));
                }
            }

            async function deleteTodo(id) {
                const res = await fetch(`/api/todos/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' },
                });
                if (res.ok) {
                    setTodos(todos.filter(t => t.id !== id));
                }
            }

            const doneCount = todos.filter(t => t.is_completed).length;

            return (
                <>
                    <nav className="dashboard-nav">
                        <div className="nav-logo">
                            <span className="todo">TO-DO</span>
                            <span className="list">LIST</span>
                            <span className="tag">PRO</span>
                        </div>
                        <div className="status-box">
                            <span className="pulse-red"></span>
                            <span>{doneCount}/{todos.length} DONE</span>
                        </div>
                    </nav>

                    <header className="hero-section">
                        <div className="hero-content">
                            <p className="sub-title">RACE DAY CHECKLIST</p>
                            <h1 className="main-title">
                                MY <span className="neon-text">TASKS</span>
                            </h1>
                        </div>
                    </header>

                    <main className="container">
                        <h2 className="section-header">
                            <span className="red-slash">/</span> ADD NEW TASK
                        </h2>

                        <form className="todo-form" onSubmit={addTodo}>
                            <input
                                value={newTitle}
                                onChange={e => setNewTitle(e.target.value)}
                                placeholder="Add a new task..."
                                required
                            />
                            <button type="submit" className="cta-btn">ADD</button>
                        </form>

                        <h2 className="section-header">
                            <span className="red-slash">/</span> THE GRID
                        </h2>

                        {todos.length === 0 ? (
                            <p className="empty">NO TASKS ON THE TRACK YET</p>
                        ) : (
                            <ul className="todo-list">
                                {todos.map(todo => (
                                    <li key={todo.id} className="todo-item">
                                        <div className="todo-left">
                                            <input
                                                type="checkbox"
                                                checked={!!todo.is_completed}
                                                onChange={() => toggleTodo(todo)}
                                            />
                                            <span className={'todo-title ' + (todo.is_completed ? 'completed' : '')}>
                                                {todo.title}
                                            </span>
                                        </div>
                                        <button className="delete-btn" onClick={() => deleteTodo(todo.id)}>
                                            Delete
                                        </button>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </main>

                    <footer className="footer">
                        <p className="footer-credit">TO-DO LIST // BUILT WITH LARAVEL + REACT</p>
                    </footer>
                </>
            );
        }

        ReactDOM.createRoot(document.getElementById('app')).render(<App />);
    </script>
</body>
</html>