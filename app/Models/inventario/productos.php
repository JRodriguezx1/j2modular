<?php

namespace App\Models\inventario;

class productos extends \App\Models\ActiveRecord {
    protected static $tabla = 'productos';
    protected static $columnasDB = ['id', 'idcategoria', 'idunidadmedida', 'nombre', 'foto', 'impuesto', 'marca', 'tipoproducto', 'tipoproduccion', 'sku', 'unidadmedida', 'preciopersonalizado', 'descripcion', 'peso', 'medidas', 'color', 'funcion', 'uso', 'fabricante', 'garantia', 'stock', 'stockminimo', 'categoria', 'merma', 'rendimientoestandar', 'precio_compra', 'precio_venta', 'percentcomision', 'prioridadcomision', 'fecha_ingreso', 'estado', 'visible'];
    
    //public $id;
    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->idcategoria = $args['idcategoria'] ?? '';
        $this->idunidadmedida = $args['idunidadmedida']??1; //por defecto unidad
        $this->nombre = $args['nombre'] ?? '';
        $this->foto = $args['foto'] ?? '';
        $this->impuesto = $args['impuesto'] ?? 0;
        $this->marca = $args['marca'] ?? '';
        $this->tipoproducto = $args['tipoproducto']??0;  // 0 = simple,  1 = compuesto
        $this->tipoproduccion = $args['tipoproduccion']??0; // 0 = inmediato,  1 = construccion solo aplica para productos compuesto
        $this->sku = $args['sku'] ?? '';
        $this->unidadmedida = $args['unidadmedida']??'Unidades';
        $this->preciopersonalizado = $args['preciopersonalizado']??0;
        $this->descripcion = $args['descripcion'] ?? '';
        $this->peso = $args['peso'] ?? '';
        $this->medidas = $args['medidas'] ?? '';
        $this->color = $args['color '] ?? '';
        $this->funcion = $args['funcion'] ?? '';
        $this->uso = $args['uso'] ?? '';
        $this->fabricante = $args['fabricante'] ?? '';
        $this->garantia = $args['garantia'] ?? '';
        $this->stock = !empty($args['stock']) ? $args['stock']: 0;
        $this->stockminimo = !empty($args['stockminimo']) ? $args['stockminimo'] : 1;
        $this->categoria = $args['categoria'] ?? '';
        $this->merma = $args['merma'] ?? 0;
        $this->rendimientoestandar = $args['rendimientoestandar'] ?? 1;
        $this->precio_compra = !empty($args['precio_compra']) ? $args['precio_compra']:  0;
        $this->precio_venta = $args['precio_venta'] ?? '';
        $this->percentcomision = $args['percentcomision'] ?? 0;
        $this->prioridadcomision = $args['prioridadcomision'] ?? 0;  //0 = usuario,  1 = producto
        $this->fecha_ingreso = $args['fecha_ingreso'] ?? date('Y-m-d H:i:s');
        $this->estado = $args['estado']??1;  // 0 = inactivo,  1 = activo
        $this->visible = $args['visible']??1;  // 0 = no visible,  1 = visible
    }

    // Validación para productos nuevos
    public function validar_nuevo_producto():array {
        if(!$this->idcategoria || !is_numeric($this->idcategoria))self::$alertas['error'][] = 'La categoria del producto no seleccionada';
        if(!$this->nombre)self::$alertas['error'][] = 'El Nombre del producto es Obligatorio';
        if(strlen($this->nombre)>89)self::$alertas['error'][] = 'El Nombre del producto no debe superar los 52 caracteres';
        if($this->sku)
          if(strlen($this->sku)>15)self::$alertas['error'][] = 'El codigo del producto no debe ser mayor a 15 digitos';
        if($this->descripcion)
          if(strlen($this->descripcion)>249)self::$alertas['error'][] = 'La descripcion no debe supear los 249 caracteres';
        //if(!$this->stock)self::$alertas['error'][] = 'Colocar el stock inicial del producto';
        //if(!$this->precio_compra)self::$alertas['error'][] = 'Colocar el precio de compra del producto';
        if(!$this->precio_venta)self::$alertas['error'][] = 'Colocar el precio de venta del producto';
        if(isset($this->percentcomision) && trim($this->percentcomision) == '')$this->percentcomision = 0;
        return self::$alertas;
    }

    public function validarimgproducto($FILE) {
      if($FILE['foto']['name'] && $FILE['foto']['size']>5000000) {
          self::$alertas['error'][] = 'La foto no puede pasar los 4.5 MB';
      }
      if($FILE['foto']['name'] && $FILE['foto']['type']!="image/jpeg" && $FILE['foto']['type']!="image/png") {
          self::$alertas['error'][] = 'Seleccione una imagen en formato jpeg o png';
      }
      return self::$alertas;
    }


    public function equivalencias(int $idproducto, int $idunidadbase):array|null {
      $arrayunidadesmedida = ['1'=>'unidad', '2'=>'gramos', '3'=>'libras', '4'=>'kilogramos', '5'=>'milimetros', '6'=>'centimetros', '7'=>'metros', '8'=>'mililitros', '9'=>'litros'];
      $equivalencias = [];
      // Factores de conversión
      $factores = [
          '1' => [ //1=unidad
              '1' => 1
          ],
          '2' => [ //2=gramos
              '2' => 1,
              '3' => 453.592,   //453.592 gramos equivale a 1 libra
              '4' => 1000  //1000 gramos equivale a 1 kilogramo
          ],
          '3' => [  //3=libras
              '3' => 1,
              '2' => 0.002,
              '4' => 2.204
          ],
          '4' => [ //4=kilogramos
              '4' => 1,
              '2' => 0.001,
              '3' => 0.453
          ],
          '5' => [ //5=milimetros
              '5' => 1,
              '6' => 10,      //10 milimetros = 1 centimetro 
              '7' => 1000    //1000 milimetros = 1 metro
          ],
          '6' => [  //6=centimetros
              '6' => 1,
              '5' => 0.1,    // 0.1 centimetro = 1 milimetro
              '7' => 100     // 100cm = 1mt
          ],
          '7' => [ //7=metros
              '7' => 1,
              '5' => 0.001,  //0.001 mt  =  1 mm
              '6' => 0.01    //0.01 mt  =  1 cm
          ],
          '8' => [ //8=mililitros
              '8' => 1,   
              '9' => 1000   //1000 ml = 1lt
          ],
          '9' => [  //9=litros
              '9' => 1,
              '8' => 0.001   //0.001lt = 1ml 
          ]
      ];

      // Verificar si la unidad base está en los factores de conversión
      if (array_key_exists($idunidadbase, $factores)) {
        // Generar conversiones para cada unidad destino
        foreach ($factores[$idunidadbase] as $unidaddestino => $factorconversion) {
          $equivalencias[] = (object) [
              'idproducto' => $idproducto,
              'idsubproducto' => 'NULL',
              'idunidadmedidabase' => $idunidadbase,
              'idunidadmedidadestino' => $unidaddestino,
              'nombreunidadbase' => $arrayunidadesmedida[$idunidadbase],
              'nombreunidaddestino' => $arrayunidadesmedida[$unidaddestino],
              'factorconversion' => $factorconversion
          ];
        }
      }else{
        $nuevaunidadmedida = unidadesmedida::find('id', $idunidadbase);
        if($nuevaunidadmedida){
            $equivalencias[] = (object) [
                'idproducto' => $idproducto,
                'idsubproducto' => 'NULL',
                'idunidadmedidabase' => $idunidadbase,
                'idunidadmedidadestino' => $idunidadbase,
                'nombreunidadbase' => $nuevaunidadmedida->nombre,
                'nombreunidaddestino' => $nuevaunidadmedida->nombre,
                'factorconversion' => 1
            ];
        }else{
            return null;
        }
      }
      return $equivalencias;
    }

    /*public static function indicadoresAllProducts():array|NULL{
      $query="SELECT *, SUM(stock*precio_compra) OVER () AS valorinv, 
      COUNT(id) OVER () AS cantidadreferencias, 
      SUM(stock) OVER () AS cantidadproductos,
      SUM(CASE WHEN stock < 10 THEN 1 ELSE 0 END) OVER () AS bajostock,
      SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) OVER () AS productosagotados
      FROM ".self::$tabla.";";
      $array = self::camposJoinObj($query);
      return $array;
    }*/


    public static function SelectProducts_Category_StockXsucursal():array{
        $idsucursal = id_sucursal();
        $sql = "SELECT p.id as ID, p.idcategoria, p.nombre, p.foto, p.tipoproducto, p.tipoproduccion, p.sku, p.precio_venta, p.estado, p.visible, 
                sps.productoid, sps.sucursalid, sps.stock, sps.habilitarventa, c.nombre as categoria
                FROM productos p 
                JOIN stockproductossucursal sps ON p.id = sps.productoid
                JOIN categorias c ON p.idcategoria = c.id
                WHERE sps.sucursalid = $idsucursal  AND  sps.habilitarventa = '1';";
        $array = self::camposJoinObj($sql);
        return $array;
    }


    public static function formatExportExcel():array{
        $idsucursal = id_sucursal();
        $sql = "SELECT p.id as ID, p.idcategoria AS ID_CATEGORIA, p.idunidadmedida AS ID_UNIDAD, p.nombre AS NOMBRE_PRODUCTO, p.impuesto AS IMPUESTO, 
                p.tipoproducto AS TIPO_PRODUCTO, p.tipoproduccion AS TIPO_PRODUCCION, p.sku AS SKU, p.preciopersonalizado AS PRECIO_ADICIONAL, 
                sps.stock AS STOCK, sps.stockminimo AS STOCK_MINIMO, p.precio_compra AS PRECIO_COMPRA, p.precio_venta AS PRECIO_VENTA, sps.habilitarventa AS HABILITARVENTA
                FROM productos p JOIN stockproductossucursal sps ON p.id = sps.productoid WHERE p.visible = 1 AND sps.sucursalid = $idsucursal;";
        $array = self::camposJoinObj($sql);
        return $array;
    }


/////////// METODOS USADOS POR RESTAURANT /////////////

    //Consultar el producto vendible
    /*public static function buscarSimpleParaOrden(int $productoId, int $sucursalId): ?array{
        $db = self::getDB();
        $sql = "SELECT p.id, p.nombre, p.foto, p.tipoproducto, p.tipoproduccion, p.rendimientoestandar,
                    p.precio_compra, p.precio_venta, p.impuesto, p.percentcomision, p.prioridadcomision, s.promediostock
                FROM productos p
                JOIN stockproductossucursal s ON s.productoid = p.id AND s.sucursalid = ?
                WHERE p.id = ? AND p.estado = 1 AND p.visible = 1 AND p.tipoproducto = 0 AND s.habilitarventa = 1 LIMIT 1";

        $stmt = $db->prepare($sql);
        try{
            $stmt->bind_param('ii', $sucursalId, $productoId);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc() ?: null;
        }finally{
            $stmt->close();
        }
    }*/


    /**
    * Consulta todos los productos simples del pedido.
    * Devuelve un arreglo indexado por ID del producto.
    */
    public static function buscarSimplesParaOrden(array $productIds, int $sucursalId): array{
        $productIds = array_values(array_unique(array_map('intval', $productIds)));

        if($sucursalId <= 0 || $productIds === [] || min($productIds) <= 0)
            throw new \InvalidArgumentException('Los productos o la sucursal no son válidos.');

        $placeholders = implode(', ', array_fill(0, count($productIds), '?'));
        $sql = "
            SELECT
                p.id, p.nombre, p.foto,
                p.tipoproduccion, p.rendimientoestandar,
                p.precio_compra, p.precio_venta, p.impuesto,
                p.percentcomision, p.prioridadcomision,
                s.promediostock
            FROM productos p
            INNER JOIN stockproductossucursal s ON s.productoid = p.id
            AND s.sucursalid = ? WHERE p.id IN ($placeholders) AND p.estado = 1 AND p.tipoproducto = 0 AND s.habilitarventa = 1";
        $stmt = self::getDB()->prepare($sql);

        try {
            $stmt->execute([$sucursalId, ...$productIds]);
            $products = [];
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc())
                $products[(int)$row['id']] = $row;

            return $products;
        } finally {
            $stmt->close();
        }
    }


    /**
    * Primera página del catálogo de productos simples vendibles.
    * Devuelve únicamente los campos necesarios para mostrar las tarjetas.
    */
    public static function listarSimplesVendiblesParaCatalogo(int $sucursalId, int $limite = 24, int $pagina = 1, ?int $categoriaId = null, ?int $tamanoPagina = null, ?string $busqueda = null): array{
        if($sucursalId <= 0 || $limite < 1 || $limite > 30 || $pagina < 1 || ($categoriaId !== null && $categoriaId <= 0))
            throw new \InvalidArgumentException('Parámetros de catálogo no válidos.');
        $tamanoPagina ??= $limite;

        if($tamanoPagina < 1 || $tamanoPagina > $limite)
            throw new \InvalidArgumentException('Tamaño de página no válido.');
        $offset = ($pagina - 1) * $tamanoPagina;

        $termino = trim($busqueda ?? '');
        $like = null;

        $sql = "SELECT p.id, p.idcategoria AS categoriaId, p.nombre, p.foto, p.impuesto, p.tipoproducto, p.tipoproduccion, p.sku, p.rendimientoestandar, p.precio_venta AS precioVenta, p.percentcomision, p.prioridadcomision
                FROM productos p
                INNER JOIN stockproductossucursal s ON s.productoid = p.id
                AND s.sucursalid = ? WHERE p.estado = 1 AND p.visible = 1 AND p.tipoproducto = 0 AND s.habilitarventa = 1";
        
        if($categoriaId !== null)$sql .= " AND p.idcategoria = ?";
        if ($termino !== ''){
            // % y _ escritos por el usuario se buscan como caracteres normales.
            $escapado = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $termino);
            $like = '%' . $escapado . '%';
            $sql .= " AND (p.nombre LIKE ? ESCAPE '!' OR p.sku LIKE ? ESCAPE '!')";
        }

        $sql .= " ORDER BY p.nombre ASC, p.id ASC LIMIT ? OFFSET ?";
        $stmt = self::getDB()->prepare($sql);
        try{
            if($categoriaId === null && $like === null){
                $stmt->bind_param('iii', $sucursalId, $limite, $offset);
            }elseif ($categoriaId !== null && $like === null){
                $stmt->bind_param('iiii', $sucursalId, $categoriaId, $limite, $offset);
            }elseif ($categoriaId === null){
                $stmt->bind_param('issii', $sucursalId, $like, $like, $limite, $offset);
            }else{
                $stmt->bind_param('iissii', $sucursalId, $categoriaId, $like, $like, $limite, $offset);
            }
            
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }finally{
            $stmt->close();
        }
    }
    
}