CREATE TABLE DEPARTAMENTOS
( codigod integer,
 nombre char(50),
 PRIMARY KEY (codigod));

CREATE TABLE JORNADA
(codigoj integer,
 entrada time,
 salida time,
 nomjor char(50),
 PRIMARY KEY (codigoj));

CREATE TABLE EMPLEADOS
( codigoe integer,
 nombre char(50),
 codigod integer,
 codigoj integer,
 PRIMARY KEY (codigoe),
 FOREIGN KEY (codigod) REFERENCES DEPARTAMENTOS,
 FOREIGN KEY (codigoj) REFERENCES JORNADA);

 CREATE TABLE MARCAS
( tipo_marca char(50),
 hora time,
 fecha date,
 codigoe integer,
 PRIMARY KEY (fecha , codigoe, tipo_marca),
 FOREIGN KEY (codigoe) REFERENCES EMPLEADOS);
 

 CREATE TABLE PERMISOS
(codigop integer,
 motivo char(50),
 fecha date,
 codigoe integer,
 PRIMARY KEY (codigop),
 FOREIGN KEY (codigoe) REFERENCES EMPLEADOS);

CREATE TABLE usuarios
( Id integer,
 Email char(50),
 contraseña integer,
 PRIMARY KEY (Id));
