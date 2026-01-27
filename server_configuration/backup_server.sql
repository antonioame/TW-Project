--
-- PostgreSQL database cluster dump
--

\restrict vUh5hY9s9AibfIfFeZcxnBiEpXdO4trArccvIMT4kRwkSxq06CFc6wuc6ha5RGY

SET default_transaction_read_only = off;

SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;

--
-- Roles
--

CREATE ROLE anto;
ALTER ROLE anto WITH SUPERUSER INHERIT CREATEROLE CREATEDB LOGIN NOREPLICATION NOBYPASSRLS;
CREATE ROLE postgres;
ALTER ROLE postgres WITH SUPERUSER INHERIT CREATEROLE CREATEDB LOGIN REPLICATION BYPASSRLS PASSWORD 'SCRAM-SHA-256$4096:nYjgxfvUjDZdzHiAO/LICA==$mM72rx+0AjExWR9maU8hZ2Em8dEBT6YwA2W84vz8Hss=:gXYfm5DJ26yNPz48uEosjdDaKv5nIMXpOB/sfFoNG+k=';
CREATE ROLE www;
ALTER ROLE www WITH NOSUPERUSER INHERIT NOCREATEROLE NOCREATEDB LOGIN NOREPLICATION NOBYPASSRLS PASSWORD 'SCRAM-SHA-256$4096:m7E4HwTriDIPi3O36Vea5A==$FiAFwbqwkzT/rk9oBYfWHdinxSXbZDmT/alTyC7LySo=:ryF3jScuSNmQdH0sqrR7Zz/lrhP+lsDBMFET9UFw8no=';

--
-- User Configurations
--








\unrestrict vUh5hY9s9AibfIfFeZcxnBiEpXdO4trArccvIMT4kRwkSxq06CFc6wuc6ha5RGY

--
-- Databases
--

--
-- Database "template1" dump
--

\connect template1

--
-- PostgreSQL database dump
--

\restrict HltkoG1KVA7PwZIevI8huaTQBSYEHizWaIuFZ9pX6FDBOx6w6uTMpcb3Bd4VOOx

-- Dumped from database version 18.1 (Postgres.app)
-- Dumped by pg_dump version 18.1 (Postgres.app)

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

--
-- PostgreSQL database dump complete
--

\unrestrict HltkoG1KVA7PwZIevI8huaTQBSYEHizWaIuFZ9pX6FDBOx6w6uTMpcb3Bd4VOOx

--
-- Database "TW" dump
--

--
-- PostgreSQL database dump
--

\restrict JW0hIW6QmUWPrQDk43EB5Pq9m5GcUx2QlozekNdHDC0ynZgwndwdLVeJGLrA7rz

-- Dumped from database version 18.1 (Postgres.app)
-- Dumped by pg_dump version 18.1 (Postgres.app)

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

--
-- Name: TW; Type: DATABASE; Schema: -; Owner: postgres
--

CREATE DATABASE "TW" WITH TEMPLATE = template0 ENCODING = 'UTF8' LOCALE_PROVIDER = icu LOCALE = 'en_US.UTF-8' ICU_LOCALE = 'en-US';


ALTER DATABASE "TW" OWNER TO postgres;

\unrestrict JW0hIW6QmUWPrQDk43EB5Pq9m5GcUx2QlozekNdHDC0ynZgwndwdLVeJGLrA7rz
\connect "TW"
\restrict JW0hIW6QmUWPrQDk43EB5Pq9m5GcUx2QlozekNdHDC0ynZgwndwdLVeJGLrA7rz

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
-- Name: games; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.games (
    title "text" NOT NULL,
    price double precision NOT NULL,
    brief_description "text" NOT NULL,
    long_description "text" NOT NULL,
    cover_image "text" NOT NULL,
    playstation_supported boolean DEFAULT false NOT NULL,
    xbox_supported boolean DEFAULT false NOT NULL,
    nintendo_supported boolean DEFAULT false NOT NULL,
    pc_supported boolean DEFAULT false NOT NULL,
    languages "text"[] NOT NULL,
    genres "text"[] NOT NULL,
    rating integer DEFAULT 0 NOT NULL,
    release_date date NOT NULL,
    developer "text" NOT NULL,
    publisher "text" NOT NULL,
    media "text"[] NOT NULL
);


ALTER TABLE public.games OWNER TO postgres;

--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    username "text" NOT NULL,
    password "text" NOT NULL,
    mail "text" NOT NULL,
    name "text" NOT NULL,
    surname "text" NOT NULL,
    birthdate date NOT NULL
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Data for Name: games; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.games (title, price, brief_description, long_description, cover_image, playstation_supported, xbox_supported, nintendo_supported, pc_supported, languages, genres, rating, release_date, developer, media) FROM stdin;
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (username, password, mail, name, surname, birthdate) FROM stdin;
\.


--
-- Name: games games_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.games
    ADD CONSTRAINT games_pkey PRIMARY KEY (title);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (username);


--
-- PostgreSQL database dump complete
--

\unrestrict JW0hIW6QmUWPrQDk43EB5Pq9m5GcUx2QlozekNdHDC0ynZgwndwdLVeJGLrA7rz

--
-- Database "postgres" dump
--

\connect postgres

--
-- PostgreSQL database dump
--

\restrict 1kOQyNA7C6JiFISpm2bT2EyOiu9rO0fN3Yv9GCpWkY2P9tbgqMfABNaV8QGhKMl

-- Dumped from database version 18.1 (Postgres.app)
-- Dumped by pg_dump version 18.1 (Postgres.app)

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

--
-- PostgreSQL database dump complete
--

\unrestrict 1kOQyNA7C6JiFISpm2bT2EyOiu9rO0fN3Yv9GCpWkY2P9tbgqMfABNaV8QGhKMl

--
-- PostgreSQL database cluster dump complete
--

