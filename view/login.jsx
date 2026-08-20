import "../CSS/Login.css";
import { login } from "../JS/Login";
import { Link } from "react-router-dom";

function Login() {

    return (

        <div className="login-container">

            <header className="login-header">

                <Link to="/" className="volver">
                    ⬅ Volver al Inicio
                </Link>

                <h1>CREATIX</h1>
                <p>Personaliza tus ideas</p>

            </header>


            <div className="login-card">

                <h2>Iniciar Sesión</h2>

                <form onSubmit={login}>

                    <input
                        type="email"
                        placeholder="Correo electrónico"
                        id="correo"
                        required
                    />

                    <input
                        type="password"
                        placeholder="Contraseña"
                        id="password"
                        required
                    />

                    <button type="submit">
                        Ingresar
                    </button>

                </form>


                <div className="opciones">

                    <Link to="/recuperar">
                        ¿Olvidaste tu contraseña?
                    </Link>

                    <Link to="/registro">
                        Registrarse
                    </Link>

                </div>

            </div>

            <footer>

                <h3>Creatix</h3>

                <p>
                    Plataforma especializada en productos personalizados,
                    estampados y regalos únicos.
                </p>

                <small>
                    © 2026 Creatix. Todos los derechos reservados.
                </small>

            </footer>

        </div>

    );

}

export default Login;