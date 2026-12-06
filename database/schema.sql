-- PostgreSQL schema snapshot for TheaRai.
-- This file creates table structures only; it does not include application data.

CREATE SCHEMA laravel;

CREATE SEQUENCE laravel.users_id_seq AS bigint;
CREATE SEQUENCE laravel.tables_id_seq AS bigint;
CREATE SEQUENCE laravel.jobs_id_seq AS bigint;

CREATE TABLE laravel.branches (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  name text NOT NULL,
  address text,
  created_at timestamp without time zone DEFAULT now(),
  deleted_at timestamp without time zone,
  CONSTRAINT branches_pkey PRIMARY KEY (id)
);

CREATE TABLE laravel.units (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  created_at timestamp without time zone NOT NULL DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  name text NOT NULL UNIQUE,
  abbreviation text NOT NULL UNIQUE,
  deleted_at timestamp without time zone,
  CONSTRAINT units_pkey PRIMARY KEY (id)
);

CREATE TABLE laravel.ingredient_categories (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL UNIQUE,
  name text NOT NULL UNIQUE,
  created_at timestamp without time zone NOT NULL DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  deleted_at timestamp without time zone,
  CONSTRAINT ingredient_categories_pkey PRIMARY KEY (id)
);

CREATE TABLE laravel.menu_categories (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  name text NOT NULL UNIQUE,
  created_at timestamp without time zone DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  deleted_at timestamp without time zone,
  CONSTRAINT menu_categories_pkey PRIMARY KEY (id)
);

CREATE TABLE laravel.users (
  id bigint NOT NULL DEFAULT nextval('laravel.users_id_seq'::regclass),
  name character varying NOT NULL,
  email character varying NOT NULL UNIQUE,
  role character varying NOT NULL DEFAULT 'staff'::character varying,
  email_verified_at timestamp without time zone,
  password character varying NOT NULL,
  remember_token character varying,
  created_at timestamp without time zone,
  updated_at timestamp without time zone,
  deleted_at timestamp without time zone,
  branch_id bigint,
  last_seen_at timestamp without time zone,
  phone_number character varying,
  CONSTRAINT users_pkey PRIMARY KEY (id),
  CONSTRAINT users_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id)
);

ALTER SEQUENCE laravel.users_id_seq OWNED BY laravel.users.id;

CREATE TABLE laravel.tables (
  id bigint NOT NULL DEFAULT nextval('laravel.tables_id_seq'::regclass),
  branch_id bigint,
  table_number character varying NOT NULL,
  created_at timestamp without time zone DEFAULT now(),
  updated_at timestamp without time zone DEFAULT now(),
  deleted_at timestamp without time zone,
  CONSTRAINT tables_pkey PRIMARY KEY (id),
  CONSTRAINT tables_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id)
);

ALTER SEQUENCE laravel.tables_id_seq OWNED BY laravel.tables.id;

CREATE TABLE laravel.ingredients (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL UNIQUE,
  item_code text NOT NULL UNIQUE,
  created_at timestamp without time zone NOT NULL DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  name text NOT NULL,
  category_id bigint NOT NULL,
  primary_unit_id bigint NOT NULL,
  secondary_unit_id bigint NOT NULL,
  conversion_factor numeric NOT NULL DEFAULT 1.0,
  img_url text,
  description text,
  remarks text DEFAULT '''Opening Stock'''::text,
  updated_at timestamp without time zone DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  deleted_at timestamp without time zone,
  CONSTRAINT ingredients_pkey PRIMARY KEY (id),
  CONSTRAINT ingredients_category_id_fkey FOREIGN KEY (category_id) REFERENCES laravel.ingredient_categories(id),
  CONSTRAINT ingredients_primary_unit_fkey FOREIGN KEY (primary_unit_id) REFERENCES laravel.units(id),
  CONSTRAINT ingredients_secondary_unit_fkey FOREIGN KEY (secondary_unit_id) REFERENCES laravel.units(id)
);

CREATE TABLE laravel.menu_items (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  name text NOT NULL,
  category_id bigint,
  final_price numeric NOT NULL DEFAULT 0.00,
  img_url text,
  description text,
  created_at timestamp without time zone DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  updated_at timestamp without time zone DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  deleted_at timestamp without time zone,
  CONSTRAINT menu_items_pkey PRIMARY KEY (id),
  CONSTRAINT menu_items_category_id_fkey FOREIGN KEY (category_id) REFERENCES laravel.menu_categories(id)
);

CREATE TABLE laravel.branch_menu_items (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  branch_id bigint,
  menu_item_id bigint,
  is_available boolean DEFAULT true,
  branch_price numeric,
  disabled_reason character varying,
  CONSTRAINT branch_menu_items_pkey PRIMARY KEY (id),
  CONSTRAINT branch_menu_items_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id),
  CONSTRAINT branch_menu_items_menu_item_id_fkey FOREIGN KEY (menu_item_id) REFERENCES laravel.menu_items(id)
);

CREATE TABLE laravel.branch_inventory (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  branch_id bigint,
  ingredient_id bigint,
  stock_quantity numeric DEFAULT 0 CHECK (stock_quantity >= 0::numeric),
  purchase_price numeric DEFAULT 0.00,
  alert_threshold numeric,
  total_item_value numeric GENERATED ALWAYS AS (stock_quantity * purchase_price) STORED,
  deleted_at timestamp without time zone,
  CONSTRAINT branch_inventory_pkey PRIMARY KEY (id),
  CONSTRAINT branch_inventory_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id),
  CONSTRAINT branch_inventory_ingredient_id_fkey FOREIGN KEY (ingredient_id) REFERENCES laravel.ingredients(id)
);

CREATE TABLE laravel.stock_logs (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL UNIQUE,
  created_at timestamp without time zone NOT NULL DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  ingredient_id bigint NOT NULL,
  quantity_change numeric NOT NULL,
  type text,
  remarks text,
  running_balance numeric,
  unit_cost numeric,
  branch_id bigint,
  ingredient_name text,
  source_type text,
  source_id bigint,
  order_id bigint,
  expense_id bigint,
  CONSTRAINT stock_logs_pkey PRIMARY KEY (id),
  CONSTRAINT stock_logs_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id)
);

CREATE TABLE laravel.orders (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  receipt_no text NOT NULL UNIQUE,
  total_amount numeric NOT NULL,
  cash_tendered numeric NOT NULL,
  change_amount numeric NOT NULL,
  created_at timestamp without time zone NOT NULL DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  payment_method character varying DEFAULT 'cash'::character varying,
  reference_number character varying,
  branch_id bigint,
  table_id bigint,
  payment_reference character varying,
  payment_status character varying DEFAULT 'paid'::character varying,
  updated_at timestamp without time zone DEFAULT now(),
  status character varying DEFAULT 'served'::character varying,
  refund_reason text,
  refund_condition text,
  refunded_at timestamp without time zone,
  refunded_by bigint,
  subtotal_amount numeric NOT NULL DEFAULT 0,
  discount_type character varying,
  discount_value numeric NOT NULL DEFAULT 0,
  discount_amount numeric NOT NULL DEFAULT 0,
  order_source character varying NOT NULL DEFAULT 'pos'::character varying,
  CONSTRAINT orders_pkey PRIMARY KEY (id),
  CONSTRAINT orders_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id),
  CONSTRAINT orders_table_id_fkey FOREIGN KEY (table_id) REFERENCES laravel.tables(id)
);

CREATE TABLE laravel.order_items (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  order_id bigint NOT NULL,
  menu_item_id bigint,
  quantity numeric NOT NULL,
  price_at_time numeric NOT NULL,
  subtotal numeric NOT NULL,
  created_at timestamp without time zone NOT NULL DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  menu_item_name text,
  CONSTRAINT order_items_pkey PRIMARY KEY (id),
  CONSTRAINT order_items_order_id_fkey FOREIGN KEY (order_id) REFERENCES laravel.orders(id),
  CONSTRAINT order_items_menu_item_id_fkey FOREIGN KEY (menu_item_id) REFERENCES laravel.menu_items(id)
);

CREATE TABLE laravel.menu_item_ingredient (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  menu_item_id bigint,
  ingredient_id bigint,
  quantity_used numeric NOT NULL CHECK (quantity_used > 0::numeric),
  unit_id bigint,
  CONSTRAINT menu_item_ingredient_pkey PRIMARY KEY (id),
  CONSTRAINT menu_item_ingredient_ingredient_id_fkey FOREIGN KEY (ingredient_id) REFERENCES laravel.ingredients(id),
  CONSTRAINT menu_item_ingredient_menu_item_id_fkey FOREIGN KEY (menu_item_id) REFERENCES laravel.menu_items(id),
  CONSTRAINT menu_item_ingredient_unit_id_fkey FOREIGN KEY (unit_id) REFERENCES laravel.units(id)
);

CREATE TABLE laravel.expenses (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  expense_type character varying DEFAULT 'ingredient_purchase'::character varying,
  fund_source character varying NOT NULL,
  total_amount numeric NOT NULL,
  description text,
  created_at timestamp without time zone DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  branch_id bigint,
  updated_at timestamp without time zone,
  deleted_at timestamp without time zone,
  CONSTRAINT expenses_pkey PRIMARY KEY (id),
  CONSTRAINT expenses_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id)
);

CREATE TABLE laravel.cash_transactions (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  branch_id bigint,
  expense_id bigint,
  transaction_type character varying NOT NULL,
  fund_source character varying NOT NULL,
  amount numeric NOT NULL CHECK (amount > 0::numeric),
  description text,
  created_at timestamp without time zone NOT NULL DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  CONSTRAINT cash_transactions_pkey PRIMARY KEY (id),
  CONSTRAINT cash_transactions_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id),
  CONSTRAINT cash_transactions_expense_id_fkey FOREIGN KEY (expense_id) REFERENCES laravel.expenses(id)
);

CREATE TABLE laravel.inventory_waste (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  created_at timestamp without time zone NOT NULL DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  branch_id bigint NOT NULL,
  ingredient_id bigint NOT NULL,
  quantity numeric NOT NULL CHECK (quantity > 0::numeric),
  unit_abbreviation text NOT NULL,
  unit_cost numeric NOT NULL DEFAULT 0,
  total_cost numeric NOT NULL DEFAULT 0,
  reason text NOT NULL CHECK (reason = ANY (ARRAY['expired'::text, 'spoiled'::text, 'damaged'::text, 'spilled'::text, 'contaminated'::text, 'overproduction'::text, 'other'::text])),
  remarks text NOT NULL,
  recorded_by bigint,
  ingredient_name text,
  source_stock_log_id bigint,
  CONSTRAINT inventory_waste_pkey PRIMARY KEY (id),
  CONSTRAINT inventory_waste_branch_id_fkey FOREIGN KEY (branch_id) REFERENCES laravel.branches(id),
  CONSTRAINT inventory_waste_source_stock_log_fkey FOREIGN KEY (source_stock_log_id) REFERENCES laravel.stock_logs(id)
);

CREATE TABLE laravel.activity_logs (
  id bigint GENERATED ALWAYS AS IDENTITY NOT NULL,
  created_at timestamp without time zone DEFAULT (now() AT TIME ZONE 'Asia/Manila'::text),
  user_id bigint,
  action text NOT NULL,
  model_type text NOT NULL,
  model_id bigint NOT NULL,
  description text,
  changes jsonb,
  deleted_at timestamp without time zone,
  CONSTRAINT activity_logs_pkey PRIMARY KEY (id)
);

CREATE TABLE laravel.sessions (
  id character varying NOT NULL,
  user_id bigint,
  ip_address character varying,
  user_agent text,
  payload text NOT NULL,
  last_activity integer NOT NULL,
  CONSTRAINT sessions_pkey PRIMARY KEY (id)
);

CREATE TABLE laravel.cache (
  key character varying NOT NULL,
  value text NOT NULL,
  expiration integer NOT NULL,
  CONSTRAINT cache_pkey PRIMARY KEY (key)
);

CREATE TABLE laravel.jobs (
  id bigint NOT NULL DEFAULT nextval('laravel.jobs_id_seq'::regclass),
  queue character varying NOT NULL,
  payload text NOT NULL,
  attempts smallint NOT NULL,
  reserved_at integer,
  available_at integer NOT NULL,
  created_at integer NOT NULL,
  CONSTRAINT jobs_pkey PRIMARY KEY (id)
);

ALTER SEQUENCE laravel.jobs_id_seq OWNED BY laravel.jobs.id;
