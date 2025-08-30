create table laravel.cache (
  `key` varchar(255) not null primary key,
  value mediumtext not null,
  expiration int not null
) collate = utf8mb4_unicode_ci;

create table laravel.cache_locks (
  `key` varchar(255) not null primary key,
  owner varchar(255) not null,
  expiration int not null
) collate = utf8mb4_unicode_ci;

create table laravel.caracteristicas (
  id bigint unsigned auto_increment primary key,
  nombre varchar(60) not null,
  descripcion varchar(255) null,
  estado tinyint default 1 not null,
  created_at timestamp null,
  updated_at timestamp null
) collate = utf8mb4_unicode_ci;

create table laravel.categorias (
  id bigint unsigned auto_increment primary key,
  caracteristica_id bigint unsigned not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint categorias_caracteristica_id_unique unique (caracteristica_id),
  constraint categorias_caracteristica_id_foreign foreign key (caracteristica_id) references laravel.caracteristicas (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.comprobantes (
  id bigint unsigned auto_increment primary key,
  tipo_comprobante varchar(50) not null,
  estado tinyint default 1 not null,
  created_at timestamp null,
  updated_at timestamp null
) collate = utf8mb4_unicode_ci;

create table laravel.documentos (
  id bigint unsigned auto_increment primary key,
  tipo_documento varchar(30) not null,
  created_at timestamp null,
  updated_at timestamp null
) collate = utf8mb4_unicode_ci;

create table laravel.failed_jobs (
  id bigint unsigned auto_increment primary key,
  uuid varchar(255) not null,
  connection text not null,
  queue text not null,
  payload longtext not null,
  exception longtext not null,
  failed_at timestamp default CURRENT_TIMESTAMP not null,
  constraint failed_jobs_uuid_unique unique (uuid)
) collate = utf8mb4_unicode_ci;

create table laravel.job_batches (
  id varchar(255) not null primary key,
  name varchar(255) not null,
  total_jobs int not null,
  pending_jobs int not null,
  failed_jobs int not null,
  failed_job_ids longtext not null,
  options mediumtext null,
  cancelled_at int null,
  created_at int not null,
  finished_at int null
) collate = utf8mb4_unicode_ci;

create table laravel.jobs (
  id bigint unsigned auto_increment primary key,
  queue varchar(255) not null,
  payload longtext not null,
  attempts tinyint unsigned not null,
  reserved_at int unsigned null,
  available_at int unsigned not null,
  created_at int unsigned not null
) collate = utf8mb4_unicode_ci;

create index jobs_queue_index on laravel.jobs (queue);

create table laravel.marcas (
  id bigint unsigned auto_increment primary key,
  caracteristica_id bigint unsigned not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint marcas_caracteristia_id_unique unique (caracteristica_id),
  constraint marcas_caracteristia_id_foreign foreign key (caracteristica_id) references laravel.caracteristicas (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.migrations (
  id int unsigned auto_increment primary key,
  migration varchar(255) not null,
  batch int not null
) collate = utf8mb4_unicode_ci;

create table laravel.password_reset_tokens (
  email varchar(255) not null primary key,
  token varchar(255) not null,
  created_at timestamp null
) collate = utf8mb4_unicode_ci;

create table laravel.permissions (
  id bigint unsigned auto_increment primary key,
  name varchar(255) not null,
  guard_name varchar(255) not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint permissions_name_guard_name_unique unique (name, guard_name)
) collate = utf8mb4_unicode_ci;

create table laravel.model_has_permissions (
  permission_id bigint unsigned not null,
  model_type varchar(255) not null,
  model_id bigint unsigned not null,
  primary key (permission_id, model_id, model_type),
  constraint model_has_permissions_permission_id_foreign foreign key (permission_id) references laravel.permissions (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create index model_has_permissions_model_id_model_type_index on laravel.model_has_permissions (model_id, model_type);

create table laravel.personas (
  id bigint unsigned auto_increment primary key,
  razon_social varchar(80) not null,
  direccion varchar(80) not null,
  tipo_persona varchar(200) not null,
  estado tinyint default 1 not null,
  documento_id bigint unsigned not null,
  numero_documento varchar(20) null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint unique_documento_numero unique (documento_id, numero_documento),
  constraint personas_documento_id_foreign foreign key (documento_id) references laravel.documentos (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.clientes (
  id bigint unsigned auto_increment primary key,
  persona_id bigint unsigned not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint clientes_persona_id_unique unique (persona_id),
  constraint clientes_persona_id_foreign foreign key (persona_id) references laravel.personas (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.presentaciones (
  id bigint unsigned auto_increment primary key,
  caracteristica_id bigint unsigned not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint presentaciones_caracteristia_id_unique unique (caracteristica_id),
  constraint presentaciones_caracteristia_id_foreign foreign key (caracteristica_id) references laravel.caracteristicas (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.productos (
  id bigint unsigned auto_increment primary key,
  codigo int not null,
  nombre varchar(80) not null,
  stock int unsigned default '0' not null,
  descripcion varchar(255) null,
  fecha_vencimiento date null,
  img_path varchar(255) null,
  estado tinyint default 1 not null,
  marca_id bigint unsigned not null,
  presentacione_id bigint unsigned not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint productos_marca_id_foreign foreign key (marca_id) references laravel.marcas (id) on delete cascade,
  constraint productos_presentacione_id_foreign foreign key (presentacione_id) references laravel.presentaciones (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.categoria_producto (
  id bigint unsigned auto_increment primary key,
  producto_id bigint unsigned not null,
  categoria_id bigint unsigned not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint categoria_producto_categoria_id_foreign foreign key (categoria_id) references laravel.categorias (id) on delete cascade,
  constraint categoria_producto_producto_id_foreign foreign key (producto_id) references laravel.productos (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.proveedores (
  id bigint unsigned auto_increment primary key,
  persona_id bigint unsigned not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint proveedores_persona_id_unique unique (persona_id),
  constraint proveedores_persona_id_foreign foreign key (persona_id) references laravel.personas (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.compras (
  id bigint unsigned auto_increment primary key,
  comprobante_id bigint unsigned null,
  proveedore_id bigint unsigned null,
  fecha_hora datetime not null,
  impuesto decimal(10, 2) unsigned not null,
  estado tinyint default 1 not null,
  numero_comprobante int not null,
  total decimal(8, 2) unsigned not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint compras_comprobante_id_foreign foreign key (comprobante_id) references laravel.comprobantes (id) on delete
  set
    null,
    constraint compras_proveedore_id_foreign foreign key (proveedore_id) references laravel.proveedores (id) on delete
  set
    null
) collate = utf8mb4_unicode_ci;

create table laravel.compra_producto (
  id bigint unsigned auto_increment primary key,
  compra_id bigint unsigned not null,
  producto_id bigint unsigned not null,
  cantidad int unsigned not null,
  precio_compra decimal(10, 2) not null,
  precio_venta decimal(10, 2) not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint compra_producto_compra_id_foreign foreign key (compra_id) references laravel.compras (id) on delete cascade,
  constraint compra_producto_producto_id_foreign foreign key (producto_id) references laravel.productos (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.roles (
  id bigint unsigned auto_increment primary key,
  name varchar(255) not null,
  guard_name varchar(255) not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint roles_name_guard_name_unique unique (name, guard_name)
) collate = utf8mb4_unicode_ci;

create table laravel.model_has_roles (
  role_id bigint unsigned not null,
  model_type varchar(255) not null,
  model_id bigint unsigned not null,
  primary key (role_id, model_id, model_type),
  constraint model_has_roles_role_id_foreign foreign key (role_id) references laravel.roles (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create index model_has_roles_model_id_model_type_index on laravel.model_has_roles (model_id, model_type);

create table laravel.role_has_permissions (
  permission_id bigint unsigned not null,
  role_id bigint unsigned not null,
  primary key (permission_id, role_id),
  constraint role_has_permissions_permission_id_foreign foreign key (permission_id) references laravel.permissions (id) on delete cascade,
  constraint role_has_permissions_role_id_foreign foreign key (role_id) references laravel.roles (id) on delete cascade
) collate = utf8mb4_unicode_ci;

create table laravel.sessions (
  id varchar(255) not null primary key,
  user_id bigint unsigned null,
  ip_address varchar(45) null,
  user_agent text null,
  payload longtext not null,
  last_activity int not null
) collate = utf8mb4_unicode_ci;

create index sessions_last_activity_index on laravel.sessions (last_activity);

create index sessions_user_id_index on laravel.sessions (user_id);

create table laravel.users (
  id bigint unsigned auto_increment primary key,
  name varchar(255) not null,
  email varchar(255) not null,
  email_verified_at timestamp null,
  password varchar(255) not null,
  remember_token varchar(100) null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint users_email_unique unique (email)
) collate = utf8mb4_unicode_ci;

create table laravel.ventas (
  id bigint unsigned auto_increment primary key,
  cliente_id bigint unsigned null,
  user_id bigint unsigned null,
  fecha_hora datetime not null,
  impuesto decimal(10, 2) not null,
  total decimal(10, 2) not null,
  comprobante_id bigint unsigned null,
  estado tinyint default 1 not null,
  numero_comprobante_venta int not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint ventas_cliente_id_foreign foreign key (cliente_id) references laravel.clientes (id) on delete
  set
    null,
    constraint ventas_comprobante_id_foreign foreign key (comprobante_id) references laravel.comprobantes (id) on delete
  set
    null,
    constraint ventas_user_id_foreign foreign key (user_id) references laravel.users (id) on delete
  set
    null
) collate = utf8mb4_unicode_ci;

create table laravel.producto_venta (
  id bigint unsigned auto_increment primary key,
  venta_id bigint unsigned not null,
  producto_id bigint unsigned not null,
  cantidad int unsigned not null,
  precio_venta decimal(10, 2) not null,
  descuento decimal(10, 2) not null,
  created_at timestamp null,
  updated_at timestamp null,
  constraint producto_venta_producto_id_foreign foreign key (producto_id) references laravel.productos (id) on delete cascade,
  constraint producto_venta_venta_id_foreign foreign key (venta_id) references laravel.ventas (id) on delete cascade
) collate = utf8mb4_unicode_ci;