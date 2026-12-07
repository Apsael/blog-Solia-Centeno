-- Blog Solia - Script SQL limpio
-- Base de datos: blog_solia

CREATE DATABASE IF NOT EXISTS blog_solia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_solia;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS saved_posts;
DROP TABLE IF EXISTS post_likes;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS conferences;
DROP TABLE IF EXISTS free_materials;
DROP TABLE IF EXISTS timeline_items;
DROP TABLE IF EXISTS site_settings;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    avatar VARCHAR(255) NULL,
    google_id VARCHAR(190) NULL,
    bio VARCHAR(500) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_google_id (google_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author_id INT UNSIGNED NOT NULL,
    title VARCHAR(220) NOT NULL,
    slug VARCHAR(240) NOT NULL,
    excerpt TEXT NULL,
    content LONGTEXT NOT NULL,
    cover_image VARCHAR(255) NULL,
    category VARCHAR(120) NULL,
    status ENUM('draft','published') NOT NULL DEFAULT 'published',
    published_at DATETIME NULL,
    views INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_posts_slug (slug),
    KEY idx_posts_status_published (status, published_at),
    KEY idx_posts_category (category),
    CONSTRAINT fk_posts_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    body TEXT NOT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved',
    is_spam TINYINT(1) NOT NULL DEFAULT 0,
    spam_score INT NOT NULL DEFAULT 0,
    spam_reasons VARCHAR(255) NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_comments_post_status (post_id, status, created_at),
    KEY idx_comments_spam (is_spam, status, created_at),
    CONSTRAINT fk_comments_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE post_likes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_post_likes (post_id, user_id),
    KEY idx_post_likes_post (post_id),
    CONSTRAINT fk_post_likes_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_post_likes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE saved_posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_saved_posts (post_id, user_id),
    KEY idx_saved_posts_user (user_id),
    CONSTRAINT fk_saved_posts_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_saved_posts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(220) NOT NULL,
    genre VARCHAR(180) NULL,
    description TEXT NULL,
    cover_image VARCHAR(255) NULL,
    purchase_url VARCHAR(500) NULL,
    video_url VARCHAR(500) NULL,
    details_url VARCHAR(500) NULL,
    format_note VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE conferences (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    event_date DATE NOT NULL,
    event_end_date DATE NULL,
    location VARCHAR(255) NULL,
    event_url VARCHAR(500) NULL,
    is_visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_conferences_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE free_materials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(220) NOT NULL,
    description TEXT NULL,
    material_type VARCHAR(60) NOT NULL DEFAULT 'Video',
    resource_url VARCHAR(500) NOT NULL,
    cover_image VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE timeline_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    year_label VARCHAR(20) NOT NULL,
    title VARCHAR(220) NOT NULL,
    description TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE site_settings (
    setting_key VARCHAR(120) PRIMARY KEY,
    setting_value LONGTEXT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO users (name, email, password_hash, role, avatar, google_id, bio, created_at, updated_at) VALUES
('Administrador', 'admin@example.com', '$2y$10$UMrBSWdJ0LXj62rPwGClmeW12ExMn1YxCc9ir95sgOnLxXMuMHERu', 'admin', NULL, NULL, 'Cuenta administradora de ejemplo. Cambia la contraseña antes de publicar el sitio.', NOW(), NOW());

INSERT INTO site_settings (setting_key, setting_value) VALUES
('about_name', 'Solia María Centeno de Baglivo'),
('about_intro', 'Bienvenidos. A través de esta página comparto mi proceso de transformación personal y las herramientas que me han acompañado para encontrar equilibrio entre la luz y la oscuridad de mi alma, limpiar el corazón de viejos resentimientos, sanar heridas, descubrir cada día la bendición de vivir y prosperar.'),
('about_bio', '<p>Mi nombre es <strong>Solia María Centeno Castro de Baglivo</strong>, nací en la ciudad de Montero, Santa Cruz, Estado Plurinacional de Bolivia, el 5 de abril de 1974. Hija de <strong>Roger José Centeno Sánchez</strong>, Coronel del arma de Caballería del Ejército Boliviano, y de <strong>Solia Magdalena Castro Suárez</strong>, Licenciada en Idiomas y Maestra.</p><p>Madre de dos hijos, Juan Andrés y María Carolina, y esposa de Marcello Andrés Baglivo Bouyssounade, mi compañero de vida. Soy abogada de profesión, Licenciada en Ciencias Jurídicas, con título en provisión nacional emitido por la Universidad Autónoma &quot;Gabriel René Moreno&quot; de Santa Cruz de la Sierra (Bolivia).</p><p>Me motiva ser mejor persona para dejar un legado de ejemplo de vida a mis hijos y contenido educativo para el mundo en desarrollo del ser y autoconocimiento. En este espacio encontrarás mis libros, investigaciones, reflexiones, historia y proyectos en curso.</p>'),
('about_bio_secondary', '<p>Fui asesora jurídica externa en entidades financieras, empresas privadas y consulados internacionales. También desarrollé emprendimientos comerciales independientes y durante siete años formé parte de la industria del bienestar con Herbalife, donde aprendí habilidades blandas y liderazgo.</p><p>El 31 de octubre de 2016 otorgué mi testimonio en el documental <strong>&quot;Un Crimen llamado Educación&quot;</strong> de Jurgen Klaric. Desde entonces impulso la causa del cambio del sistema educativo como embajadora de BIIALAB. Soy autora de los libros <strong>&quot;La Muerte fue la Liberación&quot;</strong> (2017) y <strong>&quot;Sobreviviendo al Sistema Educativo&quot;</strong> (2020), además de coautora en libros best seller internacionales.</p><p>Mi camino integra la escritura, la mentoría, la investigación, la espiritualidad y la educación consciente. Hoy acompaño a otras personas a transformar su historia en una fuente de propósito, sanación y crecimiento personal.</p>'),
('about_photo', 'img/Solia-Centeno-Pose-Parada.png'),
('home_hero_title', 'Transforma tu educación, sana tu historia y descubre tu propósito de vida.'),
('home_hero_subtitle', 'Un espacio de autoconocimiento, espiritualidad y crecimiento personal para reconciliarte con tu historia y vivir con propósito.'),
('home_intro', 'Bienvenidos. En este espacio comparto mi proceso de transformación personal y las herramientas que me han acompañado para encontrar equilibrio, sanar heridas, limpiar el corazón de viejos resentimientos y descubrir la bendición de vivir con propósito.'),
('contact_whatsapp', 'https://wa.link/iamobc'),
('contact_email_public', '');

INSERT INTO timeline_items (year_label, title, description, sort_order, is_visible) VALUES
('1980', 'Mi primer viaje astral a los 5 años de edad', 'A temprana edad viví experiencias profundas que despertaron en mí preguntas sobre la vida, la consciencia y la existencia. Estas vivencias marcaron el inicio de una búsqueda interior que me acompañó por años.', 1, 1),
('1988', 'Superar mi primer intento de suicidio a los 14 años', 'Una crisis existencial en la adolescencia me llevó a un momento límite. Sobrevivir a ese dolor se transformó en una lección de resiliencia, fe y reconstrucción personal.', 2, 1),
('1989', 'Leer mis primeras poesías en público', 'A los 14 años compartí mis poesías ante un auditorio de adultos. Fue una experiencia que marcó mi voz, mi sensibilidad y mi conexión con la escritura.', 3, 1),
('1997', 'Aceptar la vida en matrimonio a los 23 años', 'El matrimonio con Marcello Baglivo abrió una etapa de aprendizaje, compañerismo y crecimiento. Nuestra historia de vida se convirtió en un camino de amor y evolución compartida.', 4, 1),
('1998', 'El nacimiento de mi primer hijo', 'La llegada de Juan Andrés transformó mi mirada sobre la vida. Ser madre me enseñó sobre entrega, fortaleza y amor incondicional.', 5, 1),
('2004', 'El nacimiento de mi segunda hija', 'La llegada de María Carolina completó un capítulo hermoso en nuestra familia y profundizó mi sentido de propósito como madre y mujer.', 6, 1),
('2009', 'Cerrar mi etapa como abogada litigante', 'Después de años de ejercicio profesional, decidí cerrar un ciclo que ya no estaba alineado con mi esencia. Ese quiebre también abrió la puerta a una reinvención personal.', 7, 1),
('2010', 'Ganar mi primera vacación en crucero por metas cumplidas', 'En el mundo del emprendimiento aprendí disciplina, resiliencia y trabajo en equipo. Alcanzar metas me devolvió confianza y visión de futuro.', 8, 1),
('2016', 'Testimonio en "Un Crimen llamado Educación"', 'Compartí mi historia en el documental de Jurgen Klaric y transformé una herida personal en un mensaje de conciencia sobre el sistema educativo.', 9, 1),
('2017', 'Inicio de mi carrera como escritora', 'Retomé el sueño de escribir y comencé a convertir mi historia en libros y reflexiones para acompañar a otros en sus propios procesos de transformación.', 10, 1);

INSERT INTO books (title, genre, description, cover_image, purchase_url, video_url, details_url, format_note, sort_order, is_visible) VALUES
('Sobreviviendo al sistema educativo', 'Ensayo testimonial basado en historia real', 'Guía para superar el fracaso, la frustración y la impotencia ocasionadas por las fallas del sistema educativo, basada en mi vida. En la búsqueda de sanar las heridas del pasado y encontrar respuestas para salir de la oscuridad de la depresión, realicé una profunda investigación de mi vida y fui descubriendo el origen de los sentimientos más oscuros que estancaron mi camino hacia el éxito y la prosperidad. Este libro te cambiará la visión en relación a la educación de los hijos y te brindará herramientas para transformar emociones difíciles en impulso de vida.', 'img/libro-sobreviviendo-al-sistema-edicativo.png', 'https://a.co/d/ipO0UOn', 'https://youtu.be/hFHi2r27dqw', '', 'Disponible en versión digital en Amazon (español).', 1, 1),
('La muerte fue la liberación', 'Historia / Ficción literaria medieval', 'Esta historia nos lleva a la era medieval, ambientada entre el paradigma de la religión y el paradigma del amor. Relata la condena de una descendiente celta de la dinastía de los druidas y abre una reflexión profunda sobre creencias, libertad y conciencia. Una obra breve e intensa que invita a cuestionar los paradigmas mentales y a reconectar con la esencia del ser.', 'img/libro-la-muerte-fue-la-liberacion.png', 'https://www.amazon.com/Muerte-fue-Liberación-Spanish-ebook/dp/B07H13TL9H', 'https://youtu.be/34i5I_dt-18', '', 'Disponible en versión Kindle y tapa blanda en Amazon.', 2, 1);

INSERT INTO free_materials (title, description, material_type, resource_url, cover_image, sort_order, is_visible) VALUES
('Conversatorio del libro "Sobreviviendo al Sistema Educativo" en REDUKATE', 'Conversatorio con Jaime Iván Silva en la plataforma educativa REDUKATE de Colombia.', 'Video', 'https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw', NULL, 1, 1),
('Conferencia: La Nueva Educación basada en el Desarrollo del Ser', 'Conferencia dictada en la Universidad Amazónica de Pando - Bolivia.', 'Video', 'https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw', NULL, 2, 1),
('Cómo liberarse de la esclavitud del paradigma mental', 'Conferencia en el Espacio de Sanación Integral - Portal Holístico (Santa Cruz - Bolivia).', 'Video', 'https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw', NULL, 3, 1),
('Las 7 Leyes Naturales de Hermes Trimegisto', 'Conferencia en la plataforma educativa Edu Server sobre leyes universales y vida consciente.', 'Video', 'https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw', NULL, 4, 1),
('Conversatorio de las 7 leyes naturales de Hermes Trimegisto', 'Conversatorio en la plataforma educativa Edu Server (Santa Cruz - Bolivia).', 'Video', 'https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw', NULL, 5, 1),
('Encontrar un mentor puede ser la decisión más importante de tu vida', 'Conversatorio junto a Felix Suntura (Santa Cruz - Bolivia).', 'Video', 'https://www.youtube.com/channel/UC5hSXmsReO_AgHeiKYKrYBw', NULL, 6, 1);

INSERT INTO conferences (title, description, event_date, event_end_date, location, event_url, is_visible) VALUES
('Entrevista en "Aquí Estoy" - El Deber Radio', 'Entrevista sobre la historia personal del libro "Sobreviviendo al Sistema Educativo" y su presentación oficial.', '2020-03-14', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Taller: Manejo de emociones negativas', 'Taller de entrenamiento para la empresa de Seguros Broker CUBRE SRL.', '2020-02-07', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Entrevista en "Mujeres como Vos" - Megavisión', 'Conversación sobre la importancia de los principios y los valores.', '2020-01-10', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Conferencia "Tú eres un Ser Extraordinario"', 'Actividad con motivo del Día Internacional del Lupus en la Sala Auditorio de Roemmers, junto a CENCRO.', '2019-05-11', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Conferencia "Propuesta para el Cambio del Sistema Educativo"', 'Conferencia enfocada en el desarrollo del Ser para estudiantes de Ingeniería Comercial (FINOR/UAGRM).', '2019-05-09', NULL, 'Montero, Bolivia', NULL, 1),
('Capacitación: Manejo de emociones negativas en ventas y relación con el cliente', 'Formación como catedrática de CAINCO Capacitación para empresarios afiliados.', '2019-04-30', '2019-05-03', 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Entrenamiento: Neuroventas y Desarrollo del Ser (CAINCO)', 'Capacitación para empresarios afiliados a la Cámara de Industria y Comercio CAINCO.', '2019-01-28', '2019-01-30', 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Entrevista en Radio Betania 93.7', 'Programa "Vida la Vida" sobre herramientas para mejorar la educación.', '2018-09-15', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Entrenamiento en Neuroventas y Desarrollo del Ser (CAINCO)', 'Capacitación al equipo de ventas de CAINCO.', '2018-08-01', '2018-08-03', 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Conferencia "Sobreviviendo al Sistema Educativo"', 'Presentación en la Facultad Integral del Norte (UAGRM) para promover el cambio educativo.', '2018-08-23', NULL, 'Montero, Bolivia', NULL, 1),
('ExpoEdu 2018 - Orientación Vocacional y Desarrollo del Ser (mañana)', 'Disertación en la X Feria de Orientación Vocacional organizada por CAINCO en FEXPO.', '2018-07-27', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('ExpoEdu 2018 - Orientación Vocacional y Desarrollo del Ser (tarde)', 'Disertación en la X Feria de Orientación Vocacional organizada por CAINCO en FEXPO.', '2018-07-27', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Conferencia "Mamá no quiero ir al colegio"', 'Encuentro con docentes de Yapacaní organizado por la UAGRM y autoridades locales.', '2018-07-21', NULL, 'Yapacaní, Bolivia', NULL, 1),
('Entrevista en programa "Sin Secretos"', 'Entrevista sobre el lanzamiento del libro "Sobreviviendo al Sistema Educativo".', '2018-07-04', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Lanzamiento de conferencia "Mamá no quiero ir al Colegio"', 'Evento de lanzamiento en Hotel Sense.', '2018-06-30', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1),
('Conferencia de orientación vocacional - FINOR UAGRM', 'Charla sobre propósito de vida, desarrollo de dones y coherencia Be-Think-Do.', '2018-05-14', NULL, 'Montero, Bolivia', NULL, 1),
('Testimonio y conferencia por el cambio del sistema educativo', 'Actividad en la FINOR/UAGRM con motivo de la función del documental "Un Crimen llamado Educación".', '2017-11-29', NULL, 'Montero, Bolivia', NULL, 1),
('Foro debate: "Un Crimen llamado Educación"', 'Testimonio de vida en la UAGRM (Módulo 264) sobre el cambio educativo.', '2017-11-15', NULL, 'Santa Cruz de la Sierra, Bolivia', NULL, 1);

INSERT INTO posts (author_id, title, slug, excerpt, content, cover_image, category, status, published_at, views, created_at, updated_at) VALUES
(1, 'El duelo por la muerte de mi padre: sanar heridas emocionales', 'el-duelo-por-la-muerte-de-mi-padre-sanar-heridas-emocionales', 'Una reflexión personal sobre la pérdida, el amor, la memoria y el proceso de transformar el dolor en sanación.', '<p>La partida de mi padre marcó mi vida de una manera profunda. El duelo no es un camino lineal ni un proceso que se pueda medir con el tiempo de otros. Es una experiencia íntima que nos obliga a mirar de frente el amor, la ausencia y también las heridas que aún necesitan luz.</p><p>Honrar su memoria ha sido también una forma de honrar mi propia historia. En medio del dolor descubrí que sanar no significa olvidar, sino aprender a sostener el recuerdo con gratitud, perdón y amor.</p><p>Escribir sobre este proceso me permitió comprender que la muerte física no rompe los lazos del alma. El legado de quienes amamos permanece en lo que somos, en lo que decidimos continuar y en la forma en que elegimos vivir.</p><p>Si estás atravesando un duelo, permítete sentir. No huyas de la tristeza: escúchala. Detrás de ella también hay un mensaje de amor que te invita a reconstruirte.</p>', 'img/memoria-de-papa.png', 'Crecimiento personal', 'published', '2024-10-09 09:00:00', 120, NOW(), NOW()),
(1, 'El Osoji: construcción de hábitos en el sistema educativo', 'el-osoji-construccion-de-habitos-en-el-sistema-educativo', 'Una mirada al valor de los hábitos, la disciplina consciente y la formación del ser dentro de la educación.', '<p>La educación no debería limitarse a transmitir información. Educar también es formar hábitos, carácter y conciencia. El Osoji, una práctica japonesa de limpieza y responsabilidad compartida, nos recuerda que los pequeños actos cotidianos construyen grandes transformaciones.</p><p>Cuando un estudiante aprende a cuidar su entorno, también aprende a cuidarse a sí mismo y a respetar a los demás. La disciplina consciente no es castigo: es una forma de amor propio y de responsabilidad social.</p><p>Incorporar hábitos con sentido en el sistema educativo puede ser una de las claves para formar seres humanos más íntegros, sensibles y comprometidos con su comunidad.</p>', NULL, 'Educación consciente', 'published', '2024-07-31 09:00:00', 85, NOW(), NOW()),
(1, 'La resistencia al cambio provoca sufrimiento', 'la-resistencia-al-cambio-provoca-sufrimiento', 'Aceptar el cambio es una de las decisiones más importantes para recuperar la paz interior y avanzar.', '<p>Muchas veces no sufrimos por el cambio en sí, sino por la resistencia que ponemos ante lo inevitable. Aferrarnos a lo conocido puede darnos una falsa sensación de seguridad, pero también puede robarnos la oportunidad de crecer.</p><p>El cambio nos desafía, nos incomoda y nos confronta con nuestras creencias. Pero también nos abre puertas a nuevas versiones de nosotros mismos.</p><p>Cuando aprendemos a fluir, a confiar y a soltar el control, descubrimos que la vida tiene formas sabias de acomodar lo que necesitamos para evolucionar.</p>', NULL, 'Autoconocimiento', 'published', '2020-02-01 09:00:00', 64, NOW(), NOW());

