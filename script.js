/* ---- Columnas existentes (sin cambios) ---- */
        const pista = document.getElementById("pista");
        pista.innerHTML += pista.innerHTML;

        const pistaNaranja = document.getElementById("pista-naranja");
        const bloqueOriginalNaranja = pistaNaranja.innerHTML;
        pistaNaranja.innerHTML = bloqueOriginalNaranja.repeat(4);

        /* ---- Columnas de paralelogramos ----
           Repite el patrón lo suficiente para cubrir la ventana; la animación
           avanza exactamente un ciclo, así el bucle no se nota. */
        function construirRayitas() {
            document.querySelectorAll(".pista-rayitas").forEach(pista => {
                const altos = pista.dataset.patron.split(",").map(Number);
                const sep = Number(pista.dataset.separacion);
                const vel = Number(pista.dataset.velocidad);
                const ciclo = altos.reduce((s, h) => s + h + sep, 0);
                const repeticiones = Math.ceil(window.innerHeight / ciclo) + 2;

                pista.replaceChildren();
                for (let r = 0; r < repeticiones; r++) {
                    altos.forEach(h => {
                        const d = document.createElement("div");
                        d.className = "rayita";
                        d.style.height = h + "px";
                        d.style.marginBottom = sep + "px";
                        pista.appendChild(d);
                    });
                }
                pista.style.setProperty("--ciclo", ciclo + "px");
                pista.style.setProperty("--dur", (ciclo / vel) + "s");
            });
        }

        /* ---- Fondo de cuadros rojos ---- */
        const fondo = document.getElementById("fondo-cuadros");
        const CELDA = 56;            /* debe coincidir con el CSS */
        let cols = 0, filas = 0, celdas = [];

        function construirFondo() {
            cols = Math.ceil(window.innerWidth / CELDA);
            filas = Math.ceil(window.innerHeight / CELDA);
            fondo.style.setProperty("--cols", cols);
            fondo.replaceChildren(...Array.from({ length: cols * filas }, () => document.createElement("i")));
            celdas = Array.from(fondo.children);
        }

        /* Enciende un grupo de celdas vecinas y lo apaga pasados unos segundos */
        function encenderGrupo() {
            const cx = Math.floor(Math.random() * cols);
            const cy = Math.floor(Math.random() * filas);
            const radio = 1 + Math.floor(Math.random() * 2);

            for (let dy = -radio; dy <= radio; dy++) {
                for (let dx = -radio; dx <= radio; dx++) {
                    const x = cx + dx, y = cy + dy;
                    if (x < 0 || y < 0 || x >= cols || y >= filas || Math.random() > 0.6) continue;
                    const celda = celdas[y * cols + x];
                    celda.classList.add("on");
                    setTimeout(() => celda.classList.remove("on"), 1800 + Math.random() * 2600);
                }
            }
        }

        construirRayitas();
        construirFondo();
        setInterval(encenderGrupo, 500);

        let temporizador;
        window.addEventListener("resize", () => {
            clearTimeout(temporizador);
            temporizador = setTimeout(() => { construirRayitas(); construirFondo(); }, 200);
        });