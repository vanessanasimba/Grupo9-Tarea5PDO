--
-- PostgreSQL database dump
--

\restrict KEcfnKjaPe7BQmR7mh44yxriSPvSymk3T2SDX0QsirMNu7HhA2EmbhrIsZi3jPW

-- Dumped from database version 14.19
-- Dumped by pg_dump version 14.19

-- Started on 2025-08-31 17:05:31

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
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
-- TOC entry 210 (class 1259 OID 16423)
-- Name: producto; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.producto (
    idproducto integer NOT NULL,
    nombre character varying(120) NOT NULL,
    descripcion text,
    precio numeric(10,2) DEFAULT 0 NOT NULL,
    creado timestamp with time zone DEFAULT now() NOT NULL
);


ALTER TABLE public.producto OWNER TO postgres;

--
-- TOC entry 209 (class 1259 OID 16422)
-- Name: producto_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.producto_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.producto_id_seq OWNER TO postgres;

--
-- TOC entry 3315 (class 0 OID 0)
-- Dependencies: 209
-- Name: producto_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.producto_id_seq OWNED BY public.producto.idproducto;


--
-- TOC entry 3164 (class 2604 OID 16426)
-- Name: producto idproducto; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.producto ALTER COLUMN idproducto SET DEFAULT nextval('public.producto_id_seq'::regclass);


--
-- TOC entry 3309 (class 0 OID 16423)
-- Dependencies: 210
-- Data for Name: producto; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.producto (idproducto, nombre, descripcion, precio, creado) FROM stdin;
2	Chalecos	Claecos de mascotas talla M	35.00	2025-08-31 16:57:31.803587-05
3	Arnes de mascota M	Arnes de mascota M de diferentes colores	50.00	2025-08-31 17:01:28.355632-05
\.


--
-- TOC entry 3316 (class 0 OID 0)
-- Dependencies: 209
-- Name: producto_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.producto_id_seq', 3, true);


--
-- TOC entry 3168 (class 2606 OID 16432)
-- Name: producto producto_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.producto
    ADD CONSTRAINT producto_pkey PRIMARY KEY (idproducto);


-- Completed on 2025-08-31 17:05:32

--
-- PostgreSQL database dump complete
--

\unrestrict KEcfnKjaPe7BQmR7mh44yxriSPvSymk3T2SDX0QsirMNu7HhA2EmbhrIsZi3jPW

