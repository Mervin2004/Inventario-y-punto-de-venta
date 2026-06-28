--
-- PostgreSQL database dump
--

\restrict beQ34sEMduGBrbhzTTsa9DXqQppJd3I0G3S4MuEtOvZva6fHqA3lpmKEW7wHBfx

-- Dumped from database version 18.1
-- Dumped by pg_dump version 18.1

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: ajustes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.ajustes (
    id bigint NOT NULL,
    producto_id bigint NOT NULL,
    user_id bigint NOT NULL,
    cantidad numeric(12,3) NOT NULL,
    tipo character varying(255) NOT NULL,
    motivo character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT ajustes_tipo_check CHECK (((tipo)::text = ANY ((ARRAY['ENTRADA'::character varying, 'SALIDA'::character varying])::text[])))
);


ALTER TABLE public.ajustes OWNER TO postgres;

--
-- Name: ajustes_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.ajustes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.ajustes_id_seq OWNER TO postgres;

--
-- Name: ajustes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.ajustes_id_seq OWNED BY public.ajustes.id;


--
-- Name: arqueos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.arqueos (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    fecha_cierre timestamp(0) without time zone NOT NULL,
    total_sistema numeric(10,2) NOT NULL,
    efectivo_sistema numeric(10,2) NOT NULL,
    digital_sistema numeric(10,2) NOT NULL,
    efectivo_real numeric(10,2) NOT NULL,
    diferencia numeric(10,2) NOT NULL,
    observaciones text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    base_inicial numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    gastos_efectivo numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    descripcion_gastos text
);


ALTER TABLE public.arqueos OWNER TO postgres;

--
-- Name: arqueos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.arqueos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.arqueos_id_seq OWNER TO postgres;

--
-- Name: arqueos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.arqueos_id_seq OWNED BY public.arqueos.id;


--
-- Name: bitacoras; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.bitacoras (
    id bigint NOT NULL,
    user_id bigint,
    accion character varying(255) NOT NULL,
    detalles text,
    ip_address character varying(255),
    navegador character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.bitacoras OWNER TO postgres;

--
-- Name: bitacoras_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.bitacoras_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.bitacoras_id_seq OWNER TO postgres;

--
-- Name: bitacoras_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.bitacoras_id_seq OWNED BY public.bitacoras.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache OWNER TO postgres;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO postgres;

--
-- Name: categorias; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.categorias (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    descripcion character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.categorias OWNER TO postgres;

--
-- Name: categorias_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.categorias_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.categorias_id_seq OWNER TO postgres;

--
-- Name: categorias_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.categorias_id_seq OWNED BY public.categorias.id;


--
-- Name: clientes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.clientes (
    id bigint NOT NULL,
    nombres character varying(255) NOT NULL,
    apellidos character varying(255) NOT NULL,
    cedula character varying(255) NOT NULL,
    telefono character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.clientes OWNER TO postgres;

--
-- Name: clientes_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.clientes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.clientes_id_seq OWNER TO postgres;

--
-- Name: clientes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.clientes_id_seq OWNED BY public.clientes.id;


--
-- Name: compras; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.compras (
    id bigint NOT NULL,
    proveedor_id bigint NOT NULL,
    numero_factura character varying(255),
    fecha_compra date NOT NULL,
    total_compra numeric(10,2) NOT NULL,
    notas text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    monto_pagado numeric(10,2) DEFAULT '0'::numeric NOT NULL
);


ALTER TABLE public.compras OWNER TO postgres;

--
-- Name: compras_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.compras_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.compras_id_seq OWNER TO postgres;

--
-- Name: compras_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.compras_id_seq OWNED BY public.compras.id;


--
-- Name: configuracion; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.configuracion (
    id bigint NOT NULL,
    nombre_empresa character varying(255) DEFAULT 'Mi Negocio'::character varying NOT NULL,
    rif_nit character varying(255),
    direccion text,
    telefono character varying(255),
    email character varying(255),
    logo character varying(255),
    moneda character varying(255) DEFAULT '$'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    tasa_cambio numeric(10,2) DEFAULT '1'::numeric NOT NULL
);


ALTER TABLE public.configuracion OWNER TO postgres;

--
-- Name: configuracion_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.configuracion_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.configuracion_id_seq OWNER TO postgres;

--
-- Name: configuracion_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.configuracion_id_seq OWNED BY public.configuracion.id;


--
-- Name: detalle_compras; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detalle_compras (
    id bigint NOT NULL,
    compra_id bigint NOT NULL,
    producto_id bigint NOT NULL,
    cantidad numeric(12,3) NOT NULL,
    costo_unitario numeric(10,2) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.detalle_compras OWNER TO postgres;

--
-- Name: detalle_compras_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detalle_compras_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detalle_compras_id_seq OWNER TO postgres;

--
-- Name: detalle_compras_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detalle_compras_id_seq OWNED BY public.detalle_compras.id;


--
-- Name: detalle_ventas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detalle_ventas (
    id bigint NOT NULL,
    venta_id bigint NOT NULL,
    producto_id bigint NOT NULL,
    cantidad numeric(12,3) NOT NULL,
    precio_unitario numeric(10,2) NOT NULL,
    subtotal numeric(10,2) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.detalle_ventas OWNER TO postgres;

--
-- Name: detalle_ventas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.detalle_ventas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.detalle_ventas_id_seq OWNER TO postgres;

--
-- Name: detalle_ventas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.detalle_ventas_id_seq OWNED BY public.detalle_ventas.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.failed_jobs_id_seq OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


ALTER TABLE public.job_batches OWNER TO postgres;

--
-- Name: jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


ALTER TABLE public.jobs OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.jobs_id_seq OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: pago_compras; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pago_compras (
    id bigint NOT NULL,
    compra_id bigint NOT NULL,
    monto numeric(10,2) NOT NULL,
    fecha_pago date NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.pago_compras OWNER TO postgres;

--
-- Name: pago_compras_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pago_compras_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pago_compras_id_seq OWNER TO postgres;

--
-- Name: pago_compras_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pago_compras_id_seq OWNED BY public.pago_compras.id;


--
-- Name: pagos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pagos (
    id bigint NOT NULL,
    venta_id bigint NOT NULL,
    monto numeric(10,2) NOT NULL,
    fecha_pago date NOT NULL,
    metodo_pago character varying(255) NOT NULL,
    referencia character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.pagos OWNER TO postgres;

--
-- Name: pagos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pagos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pagos_id_seq OWNER TO postgres;

--
-- Name: pagos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pagos_id_seq OWNED BY public.pagos.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_reset_tokens OWNER TO postgres;

--
-- Name: productos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.productos (
    id bigint NOT NULL,
    codigo_barras character varying(255),
    nombre character varying(255) NOT NULL,
    descripcion text,
    precio_compra numeric(10,2) NOT NULL,
    precio_venta numeric(10,2) NOT NULL,
    stock numeric(12,3) DEFAULT 0 NOT NULL,
    proveedor_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    categoria_id bigint,
    stock_minimo numeric(12,3) DEFAULT 5 NOT NULL,
    tipo_unidad character varying(20) DEFAULT 'UNIDAD'::character varying
);


ALTER TABLE public.productos OWNER TO postgres;

--
-- Name: productos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.productos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.productos_id_seq OWNER TO postgres;

--
-- Name: productos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.productos_id_seq OWNED BY public.productos.id;


--
-- Name: proveedores; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.proveedores (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    rif_nit character varying(255),
    telefono character varying(255),
    direccion character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.proveedores OWNER TO postgres;

--
-- Name: proveedores_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.proveedores_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.proveedores_id_seq OWNER TO postgres;

--
-- Name: proveedores_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.proveedores_id_seq OWNED BY public.proveedores.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


ALTER TABLE public.sessions OWNER TO postgres;

--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    role character varying(255) DEFAULT 'cajero'::character varying NOT NULL,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: ventas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.ventas (
    id bigint NOT NULL,
    codigo_factura character varying(255),
    cliente_id bigint,
    fecha timestamp(0) without time zone NOT NULL,
    total numeric(10,2) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    estado character varying(255) DEFAULT 'pagada'::character varying NOT NULL,
    metodo_pago character varying(255),
    referencia character varying(255),
    tasa_cambio numeric(10,2) DEFAULT '1'::numeric NOT NULL
);


ALTER TABLE public.ventas OWNER TO postgres;

--
-- Name: ventas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.ventas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.ventas_id_seq OWNER TO postgres;

--
-- Name: ventas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.ventas_id_seq OWNED BY public.ventas.id;


--
-- Name: ajustes id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ajustes ALTER COLUMN id SET DEFAULT nextval('public.ajustes_id_seq'::regclass);


--
-- Name: arqueos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.arqueos ALTER COLUMN id SET DEFAULT nextval('public.arqueos_id_seq'::regclass);


--
-- Name: bitacoras id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bitacoras ALTER COLUMN id SET DEFAULT nextval('public.bitacoras_id_seq'::regclass);


--
-- Name: categorias id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.categorias ALTER COLUMN id SET DEFAULT nextval('public.categorias_id_seq'::regclass);


--
-- Name: clientes id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.clientes ALTER COLUMN id SET DEFAULT nextval('public.clientes_id_seq'::regclass);


--
-- Name: compras id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compras ALTER COLUMN id SET DEFAULT nextval('public.compras_id_seq'::regclass);


--
-- Name: configuracion id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.configuracion ALTER COLUMN id SET DEFAULT nextval('public.configuracion_id_seq'::regclass);


--
-- Name: detalle_compras id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_compras ALTER COLUMN id SET DEFAULT nextval('public.detalle_compras_id_seq'::regclass);


--
-- Name: detalle_ventas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_ventas ALTER COLUMN id SET DEFAULT nextval('public.detalle_ventas_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: pago_compras id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pago_compras ALTER COLUMN id SET DEFAULT nextval('public.pago_compras_id_seq'::regclass);


--
-- Name: pagos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pagos ALTER COLUMN id SET DEFAULT nextval('public.pagos_id_seq'::regclass);


--
-- Name: productos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos ALTER COLUMN id SET DEFAULT nextval('public.productos_id_seq'::regclass);


--
-- Name: proveedores id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.proveedores ALTER COLUMN id SET DEFAULT nextval('public.proveedores_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: ventas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas ALTER COLUMN id SET DEFAULT nextval('public.ventas_id_seq'::regclass);


--
-- Data for Name: ajustes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.ajustes (id, producto_id, user_id, cantidad, tipo, motivo, created_at, updated_at) FROM stdin;
6	4	1	15.800	ENTRADA	Carga de Inventario Inicial Correcto	2026-01-02 08:00:00	2026-01-02 19:17:24
7	3	1	10.000	ENTRADA	Ajuste de Reconstrucción de Saldo Inicial	2026-01-02 17:48:29	2026-01-02 19:20:44
8	5	1	5.500	ENTRADA	Inventario Inicial (Creación de Producto)	2026-01-03 11:58:35	2026-01-03 11:58:35
9	6	1	50.000	ENTRADA	Inventario Inicial	2026-01-03 18:03:43	2026-01-03 18:03:43
10	7	1	20.000	ENTRADA	Inventario Inicial	2026-01-03 18:10:30	2026-01-03 18:10:30
11	8	1	30.000	ENTRADA	Inventario Inicial	2026-01-03 18:22:43	2026-01-03 18:22:43
12	6	1	1.000	SALIDA	Uso Interno	2026-01-04 18:05:05	2026-01-04 18:05:05
\.


--
-- Data for Name: arqueos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.arqueos (id, user_id, fecha_cierre, total_sistema, efectivo_sistema, digital_sistema, efectivo_real, diferencia, observaciones, created_at, updated_at, base_inicial, gastos_efectivo, descripcion_gastos) FROM stdin;
1	1	2026-01-02 18:58:24	22.32	10.00	2.32	20.00	0.00	\N	2026-01-02 18:58:24	2026-01-02 18:58:24	10.00	0.00	\N
2	1	2026-01-04 12:08:04	38.47	10.00	8.47	30.00	0.00	\N	2026-01-04 12:08:04	2026-01-04 12:08:04	20.00	0.00	\N
3	1	2026-01-04 18:19:17	102.70	46.15	26.55	76.15	0.00	\N	2026-01-04 18:19:17	2026-01-04 18:19:17	30.00	0.00	\N
\.


--
-- Data for Name: bitacoras; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.bitacoras (id, user_id, accion, detalles, ip_address, navegador, created_at, updated_at) FROM stdin;
1	1	Inicio de Sesión	El usuario mervinfernandez07@gmail.com ingresó al sistema.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:15:03	2026-01-02 17:15:03
2	1	Editar Usuario	Usuario actualizado: mervinfernandez07@gmail.com | Nuevo Rol: admin	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:15:18	2026-01-02 17:15:18
3	1	Nuevo Proveedor	NESTLE (RIF: J-00012926-6)	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:16:09	2026-01-02 17:16:09
4	1	Nueva Categoría	Nombre: Bebidas	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:17:27	2026-01-02 17:17:27
5	1	Crear Producto	Nuevo: Nestea | Stock: 0 | Costo: 1 | Venta: 1.4	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:17:56	2026-01-02 17:17:56
6	1	Registrar Compra	Compra #1 | Prov: NESTLE | Total: $100 | Abonado: $100.00	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:18:34	2026-01-02 17:18:34
7	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:20:32	2026-01-02 17:20:32
8	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:20:38	2026-01-02 17:20:38
9	1	Crear Producto	Nuevo: Leche en Polvo | Stock: 0 | Costo: 2.5 | Venta: 3.3	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:27:18	2026-01-02 17:27:18
10	1	Registrar Compra	Compra #2 | Prov: NESTLE | Total: $75 | Abonado: $55.00	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:27:58	2026-01-02 17:27:58
11	1	Registrar Compra	Compra #3 | Prov: NESTLE | Total: $12.5 | Abonado: $0.00	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:29:31	2026-01-02 17:29:31
12	1	Editar Producto	Se editó el producto: Nestea.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:35:53	2026-01-02 17:35:53
13	1	Editar Producto	Se editó el producto: Leche en Polvo.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:36:30	2026-01-02 17:36:30
14	1	Crear Producto	Nuevo: Nestea | Stock Ini: 10 | Costo: 1.00 | Venta: 1.30	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:48:29	2026-01-02 17:48:29
15	1	Editar Producto	Se editó el producto: Nestea. [PRECIO VENTA: $1.30 -> $1.40]	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:48:50	2026-01-02 17:48:50
16	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:48:56	2026-01-02 17:48:56
17	1	Registrar Compra	Compra #4 | Prov: NESTLE | Total: $20 | Abonado: $20.00	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 17:49:52	2026-01-02 17:49:52
18	1	Nuevo Proveedor	Quesería Jorge Luis (RIF: J-2342523-3)	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:40:22	2026-01-02 18:40:22
19	1	Nueva Categoría	Nombre: Charcutería	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:40:41	2026-01-02 18:40:41
20	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:48:51	2026-01-02 18:48:51
21	1	Crear Producto	Nuevo: Queso (KG) | Stock Ini: 15.80	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:50:37	2026-01-02 18:50:37
22	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:50:58	2026-01-02 18:50:58
23	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:51:01	2026-01-02 18:51:01
24	1	Nuevo Cliente	Mervis Jesús Fernandez (CI: 13003960)	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:55:14	2026-01-02 18:55:14
25	1	Nueva Venta	Factura: FAC-00001 | Total: $12.32 | Cliente: Mervis Jesús Fernandez | Estado: pagada	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:55:49	2026-01-02 18:55:49
26	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:57:28	2026-01-02 18:57:28
27	1	Consulta Historial	El usuario visualizó el Historial de Cierres y Movimientos.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:57:49	2026-01-02 18:57:49
28	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:57:52	2026-01-02 18:57:52
29	1	Cierre de Caja	Cierre #1 | Total Sistema: $22.32 | Efectivo Real: $20.00 | Diferencia: $0.00	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 18:58:24	2026-01-02 18:58:24
30	1	Nueva Venta	Factura: FAC-00002 | Total: $10.50 | Cliente: Mervis Jesús Fernandez | Estado: pagada	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 19:01:12	2026-01-02 19:01:12
31	1	Nueva Venta	Factura: FAC-00003 | Total: $6.60 | Cliente: Mervis Jesús Fernandez | Estado: pagada	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 19:03:07	2026-01-02 19:03:07
32	1	Nueva Venta	Factura: FAC-00004 | Total: $5.60 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 19:15:55	2026-01-02 19:15:55
33	1	Nueva Venta	Factura: FAC-00005 | Total: $7.35 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 19:17:52	2026-01-02 19:17:52
34	1	Nuevo Proveedor	Coca Cola (RIF: J-4939849-1)	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-02 19:24:37	2026-01-02 19:24:37
35	1	Inicio de Sesión	El usuario mervinfernandez07@gmail.com ingresó al sistema.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 11:57:23	2026-01-03 11:57:23
36	1	Crear Producto	Nuevo: Jamón de Pierna (KG) | Stock Ini: 5.5	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 11:58:35	2026-01-03 11:58:35
37	1	Inicio de Sesión	El usuario mervinfernandez07@gmail.com ingresó al sistema.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:01:44	2026-01-03 18:01:44
38	1	Crear Producto	Se agregó 'Coca Cola 2Lts' con stock inicial de 50 UNIDAD	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:03:43	2026-01-03 18:03:43
39	1	Editar Producto	Editó producto Coca Cola 2Lts: 	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:04:02	2026-01-03 18:04:02
40	1	Nueva Categoría	Nombre: Condimentos	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:05:06	2026-01-03 18:05:06
41	1	Nuevo Proveedor	Molinos Nacionales C.A (RIF: J-00025543-1)	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:08:20	2026-01-03 18:08:20
42	1	Crear Producto	Se agregó 'Adobo la Comadre' con stock inicial de 20 UNIDAD	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:10:30	2026-01-03 18:10:30
43	1	Crear Producto	Se agregó 'Adobo la Comadre de Sobre' con stock inicial de 30 UNIDAD	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:22:43	2026-01-03 18:22:43
44	1	Editar Producto	Editó producto Adobo la Comadre de Sobre: 	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:27:05	2026-01-03 18:27:05
45	1	Editar Producto	Se actualizó el producto: Adobo la Comadre de Sobre	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:32:26	2026-01-03 18:32:26
46	1	Nueva Venta	Factura: FAC-00006 | Total: $7.53 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-03 18:37:05	2026-01-03 18:37:05
47	1	Inicio de Sesión	El usuario mervinfernandez07@gmail.com ingresó al sistema.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:04:38	2026-01-04 12:04:38
48	1	Nueva Venta	Factura: FAC-00007 | Total: $18.47 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:06:09	2026-01-04 12:06:09
49	1	Factura Saldada	Factura: FAC-00007 Pagada.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:07:09	2026-01-04 12:07:09
50	1	Cierre de Caja	Cierre #2 | Total Sistema: $38.47 | Efectivo Real: $30.00 | Diferencia: $0.00	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:08:04	2026-01-04 12:08:04
51	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:08:21	2026-01-04 12:08:21
52	1	Consulta Historial	El usuario visualizó el Historial de Cierres y Movimientos.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:09:46	2026-01-04 12:09:46
53	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:09:54	2026-01-04 12:09:54
54	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:16:03	2026-01-04 12:16:03
55	1	Nueva Venta	Factura: FAC-00008 | Total: $15.50 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:24:41	2026-01-04 12:24:41
56	1	Registrar Compra	Compra #5 | Prov: Quesería Jorge Luis | Total: $108.5 | Abonado: $108.50	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:25:56	2026-01-04 12:25:56
57	1	Nueva Venta	Factura: FAC-00009 | Total: $15.00 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:40:08	2026-01-04 12:40:08
58	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 12:40:28	2026-01-04 12:40:28
59	1	Configuración	Actualización de datos de la empresa	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 13:58:32	2026-01-04 13:58:32
60	1	Nueva Venta	Factura: FAC-00010 | Total: $3.30 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 13:59:00	2026-01-04 13:59:00
61	1	Configuración	Actualización de datos de la empresa	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 14:08:04	2026-01-04 14:08:04
62	1	Configuración	Actualización de datos y Tasa de Cambio	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 14:30:43	2026-01-04 14:30:43
63	1	Nueva Venta	Factura: FAC-00011 | Total: $1.40 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 14:54:04	2026-01-04 14:54:04
64	1	Nueva Venta	Factura: FAC-00012 | Total: $2.00 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 14:58:36	2026-01-04 14:58:36
65	1	Nueva Venta	Factura: FAC-00013 | Total: $3.50 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 15:03:56	2026-01-04 15:03:56
66	1	Nueva Venta	Factura: FAC-00014 | Total: $10.00 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 15:07:30	2026-01-04 15:07:30
67	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 15:09:20	2026-01-04 15:09:20
68	1	Nueva Venta	Factura: FAC-00015 | Total: $0.25 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 15:10:18	2026-01-04 15:10:18
69	1	Nueva Venta	Factura: FAC-00016 | Total: $5.25 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 15:15:44	2026-01-04 15:15:44
70	1	Nueva Venta	Factura: FAC-00017 | Total: $16.50 | Cliente: Mervis Jesús	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 15:22:32	2026-01-04 15:22:32
71	1	Abono Parcial	Factura: FAC-00017 Abono: $10.0000	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 15:42:21	2026-01-04 15:42:21
72	1	Abono Parcial	Factura: FAC-00017 Abono: $0.0100	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 15:56:58	2026-01-04 15:56:58
73	1	Abono Parcial	Factura: FAC-00017 Abono: $5.0000	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 17:33:35	2026-01-04 17:33:35
74	1	Abono Parcial	Factura: FAC-00017 Abono: $1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 17:33:55	2026-01-04 17:33:55
75	1	Factura Saldada	Factura: FAC-00017 Pagada.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 17:34:15	2026-01-04 17:34:15
76	1	Consulta Reporte	El usuario visualizó el Balance Financiero del día.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 17:41:49	2026-01-04 17:41:49
77	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:02:36	2026-01-04 18:02:36
78	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:03:57	2026-01-04 18:03:57
79	1	Ajuste Inventario	Producto: Coca Cola 2Lts | Tipo: SALIDA | Cantidad: 1 | Motivo: Uso Interno	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:05:05	2026-01-04 18:05:05
80	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:05:12	2026-01-04 18:05:12
81	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:06:40	2026-01-04 18:06:40
82	1	Consulta Historial	El usuario visualizó el Historial de Cierres y Movimientos.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:10:08	2026-01-04 18:10:08
83	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:10:18	2026-01-04 18:10:18
84	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:10:44	2026-01-04 18:10:44
85	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:11:25	2026-01-04 18:11:25
86	1	Consulta Historial	El usuario visualizó el Historial de Cierres y Movimientos.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:14:13	2026-01-04 18:14:13
87	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:14:21	2026-01-04 18:14:21
88	1	Consulta Reporte	Visualización de Balance y Cierre.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:14:42	2026-01-04 18:14:42
89	1	Cierre de Caja	Cierre #3 | Total Sistema: $102.70 | Efectivo Real: $76.15 | Diferencia: $0.00	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:19:17	2026-01-04 18:19:17
90	1	Cierre de Sesión	El usuario mervinfernandez07@gmail.com salió del sistema.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:26:27	2026-01-04 18:26:27
91	1	Inicio de Sesión	El usuario mervinfernandez07@gmail.com ingresó al sistema.	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	2026-01-04 18:29:07	2026-01-04 18:29:07
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: categorias; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.categorias (id, nombre, descripcion, created_at, updated_at) FROM stdin;
1	Bebidas	\N	2026-01-02 17:17:27	2026-01-02 17:17:27
2	Charcutería	\N	2026-01-02 18:40:41	2026-01-02 18:40:41
3	Condimentos	\N	2026-01-03 18:05:06	2026-01-03 18:05:06
\.


--
-- Data for Name: clientes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.clientes (id, nombres, apellidos, cedula, telefono, created_at, updated_at) FROM stdin;
1	Mervis Jesús	Fernandez	13003960	04122004367	2026-01-02 18:55:14	2026-01-02 18:55:14
\.


--
-- Data for Name: compras; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.compras (id, proveedor_id, numero_factura, fecha_compra, total_compra, notas, created_at, updated_at, monto_pagado) FROM stdin;
1	1	Fac-00325	2026-01-02	100.00	\N	2026-01-02 17:18:34	2026-01-02 17:18:34	100.00
2	1	Fac-00325	2026-01-02	75.00	\N	2026-01-02 17:27:58	2026-01-02 17:27:58	55.00
3	1	Fac-00324	2026-01-02	12.50	\N	2026-01-02 17:29:31	2026-01-02 17:29:31	0.00
4	1	Fac-00323	2026-01-02	20.00	\N	2026-01-02 17:49:52	2026-01-02 17:49:52	20.00
5	2	Fac-00323	2026-01-04	108.50	\N	2026-01-04 12:25:56	2026-01-04 12:25:56	108.50
\.


--
-- Data for Name: configuracion; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.configuracion (id, nombre_empresa, rif_nit, direccion, telefono, email, logo, moneda, created_at, updated_at, tasa_cambio) FROM stdin;
1	Comercial El Loquito	14.737.986	Ciudad Perdida	0412-162-0022	mervinfernandez07@gmail.com	logos/5J5DhEWrF9i6BP4t3XnxyHXPb9DoEkKPivBXF6y5.png	$	2026-01-04 13:22:16	2026-01-04 14:30:43	400.00
\.


--
-- Data for Name: detalle_compras; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detalle_compras (id, compra_id, producto_id, cantidad, costo_unitario, created_at, updated_at) FROM stdin;
1	1	1	100.000	1.00	2026-01-02 17:18:34	2026-01-02 17:18:34
2	2	2	30.000	2.50	2026-01-02 17:27:58	2026-01-02 17:27:58
3	3	2	5.000	2.50	2026-01-02 17:29:31	2026-01-02 17:29:31
4	4	3	20.000	1.00	2026-01-02 17:49:52	2026-01-02 17:49:52
5	5	5	15.500	7.00	2026-01-04 12:25:56	2026-01-04 12:25:56
\.


--
-- Data for Name: detalle_ventas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detalle_ventas (id, venta_id, producto_id, cantidad, precio_unitario, subtotal, created_at, updated_at) FROM stdin;
1	1	4	1.760	7.00	12.32	2026-01-02 18:55:49	2026-01-02 18:55:49
2	2	4	1.500	7.00	10.50	2026-01-02 19:01:12	2026-01-02 19:01:12
3	3	2	2.000	3.30	6.60	2026-01-02 19:03:07	2026-01-02 19:03:07
4	4	3	4.000	1.40	5.60	2026-01-02 19:15:55	2026-01-02 19:15:55
5	5	4	1.050	7.00	7.35	2026-01-02 19:17:52	2026-01-02 19:17:52
6	6	4	1.075	7.00	7.53	2026-01-03 18:37:05	2026-01-03 18:37:05
7	7	5	0.750	10.00	7.50	2026-01-04 12:06:09	2026-01-04 12:06:09
8	7	4	1.567	7.00	10.97	2026-01-04 12:06:09	2026-01-04 12:06:09
9	8	5	1.550	10.00	15.50	2026-01-04 12:24:41	2026-01-04 12:24:41
10	9	5	1.500	10.00	15.00	2026-01-04 12:40:08	2026-01-04 12:40:08
11	10	2	1.000	3.30	3.30	2026-01-04 13:59:00	2026-01-04 13:59:00
12	11	3	1.000	1.40	1.40	2026-01-04 14:54:04	2026-01-04 14:54:04
13	12	6	1.000	2.00	2.00	2026-01-04 14:58:36	2026-01-04 14:58:36
14	13	5	0.350	10.00	3.50	2026-01-04 15:03:56	2026-01-04 15:03:56
15	14	7	5.000	2.00	10.00	2026-01-04 15:07:30	2026-01-04 15:07:30
16	15	8	1.000	0.25	0.25	2026-01-04 15:10:18	2026-01-04 15:10:18
17	16	4	0.750	7.00	5.25	2026-01-04 15:15:44	2026-01-04 15:15:44
18	17	2	5.000	3.30	16.50	2026-01-04 15:22:32	2026-01-04 15:22:32
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2025_12_26_210742_create_proveedores_table	1
5	2025_12_26_210752_create_productos_table	1
6	2025_12_26_210758_create_movimientos_table	1
7	2025_12_27_155257_create_clientes_table	1
8	2025_12_27_155631_create_ventas_table	1
9	2025_12_27_155753_create_detalle_ventas_table	1
10	2025_12_27_232652_add_role_to_users_table	2
11	2025_12_28_202852_add_estado_to_ventas_table	3
12	2025_12_28_204209_add_pago_details_to_ventas_table	4
13	2025_12_28_213521_create_categorias_table	5
14	2025_12_28_213528_add_details_to_productos_table	6
15	2025_12_28_230748_create_ajustes_table	7
16	2025_12_29_121809_create_pagos_table	8
17	2025_12_29_185107_create_arqueos_table	9
18	2025_12_29_195557_add_base_and_gastos_to_arqueos_table	10
19	2025_12_30_181617_create_bitacoras_table	11
20	2025_12_30_183057_add_soft_deletes_to_users_table	12
21	2026_01_02_142020_create_compras_structure	13
22	2026_01_02_150602_add_pago_to_compras_table	14
23	2026_01_02_153545_create_pago_compras_table	15
24	2026_01_04_132127_create_configuracion_table	16
25	2026_01_04_141706_add_tasa_cambio_to_configuracion_table	17
26	2026_01_04_143237_add_tasa_to_ventas_table	18
\.


--
-- Data for Name: pago_compras; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pago_compras (id, compra_id, monto, fecha_pago, created_at, updated_at) FROM stdin;
1	1	100.00	2026-01-02	2026-01-02 17:18:34	2026-01-02 17:18:34
2	2	55.00	2026-01-02	2026-01-02 17:27:58	2026-01-02 17:27:58
3	4	20.00	2026-01-02	2026-01-02 17:49:52	2026-01-02 17:49:52
4	5	108.50	2026-01-04	2026-01-04 12:25:56	2026-01-04 12:25:56
\.


--
-- Data for Name: pagos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pagos (id, venta_id, monto, fecha_pago, metodo_pago, referencia, created_at, updated_at) FROM stdin;
1	1	10.00	2026-01-02	Efectivo (USD)		2026-01-02 18:55:49	2026-01-02 18:55:49
2	1	2.32	2026-01-02	Punto de Venta		2026-01-02 18:55:49	2026-01-02 18:55:49
3	2	10.50	2026-01-02	Punto de Venta		2026-01-02 19:01:12	2026-01-02 19:01:12
4	3	6.60	2026-01-02	Pago Móvil		2026-01-02 19:03:07	2026-01-02 19:03:07
5	4	5.60	2026-01-02	Transferencia		2026-01-02 19:15:55	2026-01-02 19:15:55
6	5	7.35	2026-01-02	Punto de Venta		2026-01-02 19:17:52	2026-01-02 19:17:52
7	6	7.52	2026-01-03	Punto de Venta		2026-01-03 18:37:05	2026-01-03 18:37:05
8	7	10.00	2026-01-04	Efectivo (USD)		2026-01-04 12:06:09	2026-01-04 12:06:09
9	7	8.47	2026-01-04	Punto de Venta	010146	2026-01-04 12:07:09	2026-01-04 12:07:09
10	8	15.00	2026-01-04	Efectivo (USD)		2026-01-04 12:24:41	2026-01-04 12:24:41
11	8	0.50	2026-01-04	Punto de Venta		2026-01-04 12:24:41	2026-01-04 12:24:41
12	9	15.00	2026-01-04	Efectivo (USD)		2026-01-04 12:40:08	2026-01-04 12:40:08
13	10	3.30	2026-01-04	Biopago		2026-01-04 13:59:00	2026-01-04 13:59:00
14	11	1.00	2026-01-04	Pago Móvil		2026-01-04 14:54:04	2026-01-04 14:54:04
15	11	0.40	2026-01-04	Efectivo (Bs)		2026-01-04 14:54:04	2026-01-04 14:54:04
16	12	2.00	2026-01-04	Punto de Venta		2026-01-04 14:58:36	2026-01-04 14:58:36
17	13	3.50	2026-01-04	Efectivo (Bs)		2026-01-04 15:03:56	2026-01-04 15:03:56
18	14	10.00	2026-01-04	Efectivo (USD)		2026-01-04 15:07:30	2026-01-04 15:07:30
19	15	0.25	2026-01-04	Efectivo (Bs)		2026-01-04 15:10:18	2026-01-04 15:10:18
20	16	4.25	2026-01-04	Pago Móvil		2026-01-04 15:15:44	2026-01-04 15:15:44
21	16	1.00	2026-01-04	Efectivo (USD)		2026-01-04 15:15:44	2026-01-04 15:15:44
22	17	10.00	2026-01-04	Pago Móvil	\N	2026-01-04 15:42:21	2026-01-04 15:42:21
23	17	0.01	2026-01-04	Pago Móvil	\N	2026-01-04 15:56:58	2026-01-04 15:56:58
24	17	5.00	2026-01-04	Pago Móvil	\N	2026-01-04 17:33:35	2026-01-04 17:33:35
25	17	1.00	2026-01-04	Efectivo (USD)	\N	2026-01-04 17:33:55	2026-01-04 17:33:55
26	17	0.49	2026-01-04	Biopago	\N	2026-01-04 17:34:15	2026-01-04 17:34:15
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: productos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.productos (id, codigo_barras, nombre, descripcion, precio_compra, precio_venta, stock, proveedor_id, created_at, updated_at, categoria_id, stock_minimo, tipo_unidad) FROM stdin;
1	7591127123527	Nestea	Té frío sabor a limón	1.00	1.40	100.000	1	2026-01-02 17:17:56	2026-01-02 17:35:53	1	5.000	UNIDAD
3	7591002200143	Nestea	Té sabor a Naranja	1.00	1.40	25.000	1	2026-01-02 17:48:29	2026-01-04 14:54:04	1	5.000	UNIDAD
5	\N	Jamón de Pierna	Jamón de Pierna marca JL	7.00	10.00	16.850	2	2026-01-03 11:58:35	2026-01-04 15:03:56	2	5.000	KG
7	7591127123538	Adobo la Comadre	Adobo la Comadre de pote 200gm	1.50	2.00	15.000	4	2026-01-03 18:10:30	2026-01-04 15:07:30	3	5.000	UNIDAD
8	7591127123537	Adobo la Comadre de Sobre	Adobo la Comadre de Sobre 20gm	0.15	0.25	29.000	4	2026-01-03 18:22:43	2026-01-04 15:10:18	3	5.000	UNIDAD
4	\N	Queso	Queso semi-duro	5.00	7.00	8.098	2	2026-01-02 18:50:37	2026-01-04 15:15:44	2	5.000	KG
2	7591002200145	Leche en Polvo	Leche de vaca en polvo	2.50	3.30	27.000	1	2026-01-02 17:27:18	2026-01-04 15:22:32	1	5.000	UNIDAD
6	7591002200174	Coca Cola 2Lts	Coca Cola 2 Litros	1.60	2.00	48.000	3	2026-01-03 18:03:43	2026-01-04 18:05:05	1	5.000	UNIDAD
\.


--
-- Data for Name: proveedores; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.proveedores (id, nombre, rif_nit, telefono, direccion, created_at, updated_at) FROM stdin;
1	NESTLE	J-00012926-6	0800-6378531	San Francisco	2026-01-02 17:16:09	2026-01-02 17:16:09
2	Quesería Jorge Luis	J-2342523-3	04126753758	Av. Principal casa 185	2026-01-02 18:40:22	2026-01-02 18:40:22
3	Coca Cola	J-4939849-1	04124736193	Av. Principal casa 185	2026-01-02 19:24:37	2026-01-02 19:24:37
4	Molinos Nacionales C.A	J-00025543-1	02412005271	Caracas	2026-01-03 18:08:20	2026-01-03 18:08:20
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
nPHz0frDeqCBpdY3sqdZz27Jczp1yLQL0m0UUfSp	1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36	YTo2OntzOjY6Il90b2tlbiI7czo0MDoiOE81MmJjWjF3UWN5SVhDc2FXUkVwM2tQa3l6VktFeXdwbk9kelRzNCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c3VhcmlvcyI7czo1OiJyb3V0ZSI7czoxNDoidXN1YXJpb3MuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NDoiYXV0aCI7YToxOntzOjIxOiJwYXNzd29yZF9jb25maXJtZWRfYXQiO2k6MTc2NzU2NTc0Nzt9fQ==	1767565753
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role, deleted_at) FROM stdin;
1	Mervin Fernandez	mervinfernandez07@gmail.com	2026-01-02 17:11:44	$2y$12$N1xobeh/2Tob12JuEVUc0.glf3.7mQMZYVW6lml26UTJuJNxvKjRe	\N	2026-01-02 17:11:44	2026-01-02 17:15:18	admin	\N
\.


--
-- Data for Name: ventas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.ventas (id, codigo_factura, cliente_id, fecha, total, created_at, updated_at, estado, metodo_pago, referencia, tasa_cambio) FROM stdin;
1	FAC-00001	1	2026-01-02 18:55:49	12.32	2026-01-02 18:55:49	2026-01-02 18:55:49	pagada	Múltiple	\N	1.00
2	FAC-00002	1	2026-01-02 19:01:12	10.50	2026-01-02 19:01:12	2026-01-02 19:01:12	pagada	Punto de Venta	\N	1.00
3	FAC-00003	1	2026-01-02 19:03:07	6.60	2026-01-02 19:03:07	2026-01-02 19:03:07	pagada	Pago Móvil	\N	1.00
4	FAC-00004	1	2026-01-02 19:15:55	5.60	2026-01-02 19:15:55	2026-01-02 19:15:55	pagada	Transferencia	\N	1.00
5	FAC-00005	1	2026-01-02 19:17:52	7.35	2026-01-02 19:17:52	2026-01-02 19:17:52	pagada	Punto de Venta	\N	1.00
6	FAC-00006	1	2026-01-03 18:37:05	7.52	2026-01-03 18:37:05	2026-01-03 18:37:05	pagada	Punto de Venta	\N	1.00
7	FAC-00007	1	2026-01-04 12:06:09	18.47	2026-01-04 12:06:09	2026-01-04 12:07:09	pagada	Efectivo (USD)	\N	1.00
8	FAC-00008	1	2026-01-04 12:24:40	15.50	2026-01-04 12:24:40	2026-01-04 12:24:40	pagada	Múltiple	\N	1.00
9	FAC-00009	1	2026-01-04 12:40:08	15.00	2026-01-04 12:40:08	2026-01-04 12:40:08	pagada	Efectivo (USD)	\N	1.00
10	FAC-00010	1	2026-01-04 13:59:00	3.30	2026-01-04 13:59:00	2026-01-04 13:59:00	pagada	Biopago	\N	1.00
11	FAC-00011	1	2026-01-04 14:54:04	1.40	2026-01-04 14:54:04	2026-01-04 14:54:04	pagada	Múltiple	\N	1.00
12	FAC-00012	1	2026-01-04 14:58:36	2.00	2026-01-04 14:58:36	2026-01-04 14:58:36	pagada	Punto de Venta	\N	1.00
13	FAC-00013	1	2026-01-04 15:03:56	3.50	2026-01-04 15:03:56	2026-01-04 15:03:56	pagada	Efectivo (Bs)	\N	1.00
14	FAC-00014	1	2026-01-04 15:07:30	10.00	2026-01-04 15:07:30	2026-01-04 15:07:30	pagada	Efectivo (USD)	\N	1.00
15	FAC-00015	1	2026-01-04 15:10:18	0.25	2026-01-04 15:10:18	2026-01-04 15:10:18	pagada	Efectivo (Bs)	\N	1.00
16	FAC-00016	1	2026-01-04 15:15:44	5.25	2026-01-04 15:15:44	2026-01-04 15:15:44	pagada	Múltiple	\N	1.00
17	FAC-00017	1	2026-01-04 15:22:32	16.50	2026-01-04 15:22:32	2026-01-04 17:34:15	pagada	Crédito	\N	1.00
\.


--
-- Name: ajustes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.ajustes_id_seq', 12, true);


--
-- Name: arqueos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.arqueos_id_seq', 3, true);


--
-- Name: bitacoras_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.bitacoras_id_seq', 91, true);


--
-- Name: categorias_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.categorias_id_seq', 3, true);


--
-- Name: clientes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.clientes_id_seq', 1, true);


--
-- Name: compras_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.compras_id_seq', 5, true);


--
-- Name: configuracion_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.configuracion_id_seq', 1, true);


--
-- Name: detalle_compras_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.detalle_compras_id_seq', 5, true);


--
-- Name: detalle_ventas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.detalle_ventas_id_seq', 18, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 26, true);


--
-- Name: pago_compras_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.pago_compras_id_seq', 4, true);


--
-- Name: pagos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.pagos_id_seq', 26, true);


--
-- Name: productos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.productos_id_seq', 8, true);


--
-- Name: proveedores_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.proveedores_id_seq', 4, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 2, true);


--
-- Name: ventas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.ventas_id_seq', 17, true);


--
-- Name: ajustes ajustes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ajustes
    ADD CONSTRAINT ajustes_pkey PRIMARY KEY (id);


--
-- Name: arqueos arqueos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.arqueos
    ADD CONSTRAINT arqueos_pkey PRIMARY KEY (id);


--
-- Name: bitacoras bitacoras_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bitacoras
    ADD CONSTRAINT bitacoras_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: categorias categorias_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.categorias
    ADD CONSTRAINT categorias_pkey PRIMARY KEY (id);


--
-- Name: clientes clientes_cedula_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.clientes
    ADD CONSTRAINT clientes_cedula_unique UNIQUE (cedula);


--
-- Name: clientes clientes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.clientes
    ADD CONSTRAINT clientes_pkey PRIMARY KEY (id);


--
-- Name: compras compras_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compras
    ADD CONSTRAINT compras_pkey PRIMARY KEY (id);


--
-- Name: configuracion configuracion_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.configuracion
    ADD CONSTRAINT configuracion_pkey PRIMARY KEY (id);


--
-- Name: detalle_compras detalle_compras_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_compras
    ADD CONSTRAINT detalle_compras_pkey PRIMARY KEY (id);


--
-- Name: detalle_ventas detalle_ventas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_ventas
    ADD CONSTRAINT detalle_ventas_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: pago_compras pago_compras_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pago_compras
    ADD CONSTRAINT pago_compras_pkey PRIMARY KEY (id);


--
-- Name: pagos pagos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pagos
    ADD CONSTRAINT pagos_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: productos productos_codigo_barras_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_codigo_barras_unique UNIQUE (codigo_barras);


--
-- Name: productos productos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_pkey PRIMARY KEY (id);


--
-- Name: proveedores proveedores_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.proveedores
    ADD CONSTRAINT proveedores_pkey PRIMARY KEY (id);


--
-- Name: proveedores proveedores_rif_nit_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.proveedores
    ADD CONSTRAINT proveedores_rif_nit_unique UNIQUE (rif_nit);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: ventas ventas_codigo_factura_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas
    ADD CONSTRAINT ventas_codigo_factura_unique UNIQUE (codigo_factura);


--
-- Name: ventas ventas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas
    ADD CONSTRAINT ventas_pkey PRIMARY KEY (id);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: ajustes ajustes_producto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ajustes
    ADD CONSTRAINT ajustes_producto_id_foreign FOREIGN KEY (producto_id) REFERENCES public.productos(id) ON DELETE CASCADE;


--
-- Name: ajustes ajustes_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ajustes
    ADD CONSTRAINT ajustes_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: arqueos arqueos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.arqueos
    ADD CONSTRAINT arqueos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: bitacoras bitacoras_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bitacoras
    ADD CONSTRAINT bitacoras_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: compras compras_proveedor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.compras
    ADD CONSTRAINT compras_proveedor_id_foreign FOREIGN KEY (proveedor_id) REFERENCES public.proveedores(id);


--
-- Name: detalle_compras detalle_compras_compra_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_compras
    ADD CONSTRAINT detalle_compras_compra_id_foreign FOREIGN KEY (compra_id) REFERENCES public.compras(id) ON DELETE CASCADE;


--
-- Name: detalle_compras detalle_compras_producto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_compras
    ADD CONSTRAINT detalle_compras_producto_id_foreign FOREIGN KEY (producto_id) REFERENCES public.productos(id);


--
-- Name: detalle_ventas detalle_ventas_producto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_ventas
    ADD CONSTRAINT detalle_ventas_producto_id_foreign FOREIGN KEY (producto_id) REFERENCES public.productos(id);


--
-- Name: detalle_ventas detalle_ventas_venta_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detalle_ventas
    ADD CONSTRAINT detalle_ventas_venta_id_foreign FOREIGN KEY (venta_id) REFERENCES public.ventas(id) ON DELETE CASCADE;


--
-- Name: pago_compras pago_compras_compra_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pago_compras
    ADD CONSTRAINT pago_compras_compra_id_foreign FOREIGN KEY (compra_id) REFERENCES public.compras(id) ON DELETE CASCADE;


--
-- Name: pagos pagos_venta_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pagos
    ADD CONSTRAINT pagos_venta_id_foreign FOREIGN KEY (venta_id) REFERENCES public.ventas(id) ON DELETE CASCADE;


--
-- Name: productos productos_categoria_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_categoria_id_foreign FOREIGN KEY (categoria_id) REFERENCES public.categorias(id) ON DELETE SET NULL;


--
-- Name: productos productos_proveedor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_proveedor_id_foreign FOREIGN KEY (proveedor_id) REFERENCES public.proveedores(id) ON DELETE CASCADE;


--
-- Name: ventas ventas_cliente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas
    ADD CONSTRAINT ventas_cliente_id_foreign FOREIGN KEY (cliente_id) REFERENCES public.clientes(id) ON DELETE SET NULL;


--
-- PostgreSQL database dump complete
--

\unrestrict beQ34sEMduGBrbhzTTsa9DXqQppJd3I0G3S4MuEtOvZva6fHqA3lpmKEW7wHBfx

