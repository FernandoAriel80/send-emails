<?php
declare(strict_types=1);

namespace Utils;

use InvalidArgumentException;
use PDO;
use PDOException;

/**
 * Capa de acceso a datos para ejecutar consultas y operaciones sobre una tabla.
 *
 * Proporciona métodos para recuperar, insertar, actualizar y eliminar registros,
 * construir condiciones de búsqueda, ordenar y paginar resultados, ejecutar
 * sentencias SQL y resolver relaciones entre registros.
 *
 * Las consultas se ejecutan mediante PDO y utilizan parámetros enlazados para
 * los valores dinámicos. Los nombres de tablas y columnas se validan mediante
 * los métodos internos correspondientes antes de incorporarse a determinadas
 * consultas SQL.
 *
 * @package Utils
 */
class Model
{
    /** Condiciones WHERE acumuladas para la consulta en construcción. */
    private array $wheres = [];
    /** Valores asociados a los parámetros enlazados de la consulta actual. */
    private array $params = [];
    /** Criterios ORDER BY acumulados para la consulta en construcción. */
    private array $orders = [];
    /** Cantidad máxima de registros que devolverá la consulta, si se establece. */
    private ?int $limit = null;
    /** Desplazamiento inicial de registros para la consulta, si se establece. */
    private ?int $offset = null;
    /**
     * Inicializa el modelo y establece la tabla y la conexión PDO que utilizará.
     *
     * @param string $table Nombre de la tabla principal asociada al modelo.
     * @param PDO $connection Conexión PDO utilizada para ejecutar las consultas.
     */
    public function __construct(private string $table, private PDO $connection)
    {
        $this->table = $table;
        $this->connection = $connection;
    }

    /**
     * Recupera todos los registros que coinciden con las condiciones configuradas.
     *
     * Permite seleccionar columnas específicas y aplicar los criterios de
     * filtrado, ordenamiento y límite previamente encadenados. Al finalizar,
     * restablece el estado interno de construcción de consultas.
     *
     * @param array $columns Columnas que se desean recuperar. Por defecto, todas.
     * @return array Lista de registros como arreglos asociativos.
     */
    public function get(array $columns = ['*']): array
    {
        try {
            $select = $this->buildSelect($columns);

            $sql = "SELECT {$select} FROM {$this->table}";
            $sql .= $this->buildWhere();

            if (!empty($this->orders)) {
                $sql .= ' ORDER BY ' . implode(', ', $this->orders);
            }

            if ($this->limit !== null) {
                $sql .= " LIMIT {$this->limit} OFFSET {$this->offset}";
            }

            $stmt = $this->connection->prepare($sql);
            $stmt->execute($this->params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } finally {
            $this->reset();
        }
    }

    /**
     * Recupera todos los registros de la tabla aplicando la selección y los
     * criterios configurados previamente.
     *
     * Este método actúa como una alternativa semántica de {@see get()}.
     *
     * @param array $columns Columnas que se desean recuperar. Por defecto, todas.
     * @return array Lista de registros como arreglos asociativos.
     */
    public function all(array $columns = ['*']): array
    {
        return $this->get($columns);
    }

    /**
     * Recupera el primer registro que coincide con los criterios configurados.
     *
     * Limita la consulta a un único resultado y devuelve null cuando no hay
     * registros que cumplan las condiciones.
     *
     * @param array $columns Columnas que se desean recuperar. Por defecto, todas.
     * @return array|null Registro encontrado como arreglo asociativo o null.
     */

    public function first(array $columns = ['*']): ?array
    {
        $this->limit(1);

        $results = $this->get($columns);

        return $results[0] ?? null;
    }

    /**
     * Recupera el primer registro coincidente aplicando un bloqueo exclusivo
     * y omitiendo aquellos registros que ya estén bloqueados por otras transacciones.
     *
     * Ejecuta la consulta utilizando FOR UPDATE SKIP LOCKED, permitiendo que
     * múltiples procesos puedan seleccionar registros disponibles sin esperar
     * por los bloqueos adquiridos por otros procesos.
     *
     * Debe utilizarse dentro de una transacción activa para mantener el bloqueo
     * durante la operación correspondiente.
     *
     * @param array $columns Columnas que se desean recuperar. Por defecto, todas.
     * @return array|null Registro encontrado como arreglo asociativo o null.
     * @throws PDOException Si se produce un error durante la ejecución de la consulta.
     */
    public function firstForUpdateSkipLocked(
        array $columns = ['*']
    ): ?array {
        try {
            $select = $this->buildSelect($columns);

            $sql = "SELECT {$select} FROM {$this->table}";
            $sql .= $this->buildWhere();

            if (!empty($this->orders)) {
                $sql .= ' ORDER BY ' . implode(', ', $this->orders);
            }

            $sql .= ' LIMIT 1 FOR UPDATE SKIP LOCKED';

            $stmt = $this->connection->prepare($sql);
            $stmt->execute($this->params);

            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        } finally {
            $this->reset();
        }
    }

    /**
     * Cuenta la cantidad de registros que coinciden con las condiciones actuales.
     *
     * Ejecuta una consulta COUNT(*) sobre la tabla y restablece el estado interno
     * de filtrado al finalizar.
     *
     * @return int Cantidad de registros coincidentes.
     */
    public function count(): int
    {
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table}";
            $sql .= $this->buildWhere();

            $stmt = $this->connection->prepare($sql);
            $stmt->execute($this->params);

            return (int) $stmt->fetchColumn();
        } finally {
            $this->reset();
        }
    }

    /**
     * Agrega una condición de comparación a la consulta en construcción.
     *
     * Valida la columna, el operador y el conector lógico antes de registrar la
     * condición. El valor se incorpora mediante un parámetro enlazado.
     *
     * @param string $column Nombre de la columna que se evaluará.
     * @param string $comparison Operador de comparación permitido.
     * @param mixed $value Valor que se utilizará en la comparación.
     * @param string $boolean Conector lógico AND u OR para unir la condición.
     * @return self Instancia actual para permitir el encadenamiento de métodos.
     * @throws InvalidArgumentException Si la columna, el operador o el conector no son válidos.
     */

    public function where(
        string $column,
        string $comparison,
        $value,
        string $boolean = 'AND'
    ): self {
        if (
            !preg_match(
                '/^[a-zA-Z_][a-zA-Z0-9_]*(\.[a-zA-Z_][a-zA-Z0-9_]*)?$/',
                $column
            )
        ) {
            throw new InvalidArgumentException('Columna inválida.');
        }

        $comparison = strtoupper($comparison);

        $allowed = ['=', '!=', '<', '>', '<=', '>=', 'LIKE'];

        if (!in_array($comparison, $allowed, true)) {
            throw new InvalidArgumentException('Operador no permitido.');
        }

        $boolean = strtoupper($boolean);

        if (!in_array($boolean, ['AND', 'OR'], true)) {
            throw new InvalidArgumentException('Booleano inválido.');
        }

        // Tratamiento de valores NULL.
        if ($value === null) {
            $comparison = match ($comparison) {
                '=' => 'IS NULL',
                '!=' => 'IS NOT NULL',
                default => throw new InvalidArgumentException(
                    'No se puede comparar NULL utilizando ese operador.'
                ),
            };

            $this->wheres[] = [
                'type' => 'basic',
                'sql' => "{$column} {$comparison}",
                'bool' => $boolean,
            ];

            return $this;
        }

        $param = ':w' . count($this->params);

        $this->wheres[] = [
            'type' => 'basic',
            'sql' => "{$column} {$comparison} {$param}",
            'bool' => $boolean,
        ];

        $this->params[$param] = $value;

        return $this;
    }


    /**
     * Agrega una condición de comparación que se une a las anteriores mediante OR.
     *
     * Delega la validación y el registro de la condición en {@see where()}.
     *
     * @param string $column Nombre de la columna que se evaluará.
     * @param string $comparison Operador de comparación permitido.
     * @param mixed $value Valor que se utilizará en la comparación.
     * @return self Instancia actual para permitir el encadenamiento de métodos.
     * @throws InvalidArgumentException Si la columna o el operador no son válidos.
     */
    public function orWhere(
        string $column,
        string $comparison,
        $value
    ): self {
        return $this->where($column, $comparison, $value, 'OR');
    }

    /**
     * Agrega una condición IN para comprobar si una columna coincide con alguno
     * de los valores proporcionados.
     *
     * Cada valor se incorpora mediante un parámetro enlazado. Si la lista está
     * vacía, registra una condición que no puede devolver coincidencias.
     *
     * @param string $column Nombre de la columna que se evaluará.
     * @param array $values Valores permitidos para la columna.
     * @return self Instancia actual para permitir el encadenamiento de métodos.
     * @throws InvalidArgumentException Si el nombre de la columna no es válido.
     */
    public function whereIn(string $column, array $values): self
    {
        if (
            !preg_match(
                '/^[a-zA-Z_][a-zA-Z0-9_]*(\.[a-zA-Z_][a-zA-Z0-9_]*)?$/',
                $column
            )
        ) {
            throw new InvalidArgumentException('Columna inválida.');
        }

        if (empty($values)) {
            $this->wheres[] = [
                'type' => 'basic',
                'sql' => '1 = 0',
                'bool' => 'AND',
            ];

            return $this;
        }

        $placeholders = [];

        foreach ($values as $value) {
            $param = ':wi' . count($this->params);

            $placeholders[] = $param;
            $this->params[$param] = $value;
        }

        $this->wheres[] = [
            'type' => 'basic',
            'sql' => "{$column} IN (" . implode(', ', $placeholders) . ')',
            'bool' => 'AND',
        ];

        return $this;
    }


    /**
     * Agrega una condición FIND_IN_SET para buscar un valor dentro de una
     * columna que almacena una lista separada por comas.
     *
     * Valida la columna y el conector lógico antes de registrar la condición.
     * El valor buscado se incorpora mediante un parámetro enlazado.
     *
     * @param string $column Nombre de la columna que contiene la lista separada por comas.
     * @param mixed $value Valor a buscar dentro de la lista.
     * @param string $boolean Conector lógico AND u OR para unir la condición.
     * @return self Instancia actual para permitir el encadenamiento de métodos.
     * @throws InvalidArgumentException Si la columna o el conector no son válidos.
     */
    public function whereFindInSet(
        string $column,
        $value,
        string $boolean = 'AND'
    ): self {
        if (
            !preg_match(
                '/^[a-zA-Z_][a-zA-Z0-9_]*(\.[a-zA-Z_][a-zA-Z0-9_]*)?$/',
                $column
            )
        ) {
            throw new InvalidArgumentException('Columna inválida.');
        }

        $boolean = strtoupper($boolean);

        if (!in_array($boolean, ['AND', 'OR'], true)) {
            throw new InvalidArgumentException('Booleano inválido.');
        }

        $param = ':fis' . count($this->params);

        $this->wheres[] = [
            'type' => 'basic',
            'sql' => "FIND_IN_SET({$param}, {$column})",
            'bool' => $boolean,
        ];

        $this->params[$param] = $value;

        return $this;
    }
    /**
     * Agrupa condiciones relacionadas para evaluarlas como una expresión lógica.
     *
     * Ejecuta el callback temporalmente sobre el modelo y agrega las condiciones
     * resultantes como un grupo unido a la consulta mediante AND u OR.
     *
     * @param callable $callback Función que define las condiciones del grupo.
     * @param string $boolean Conector lógico que une el grupo con las condiciones externas.
     * @return self Instancia actual para permitir el encadenamiento de métodos.
     * @throws InvalidArgumentException Si el conector lógico no es AND ni OR.
     */

    public function whereGroup(
        callable $callback,
        string $boolean = 'AND'
    ): self {
        $boolean = strtoupper($boolean);

        if (!in_array($boolean, ['AND', 'OR'], true)) {
            throw new InvalidArgumentException('Booleano inválido.');
        }

        $previousWheres = $this->wheres;
        $previousParams = $this->params;

        $this->wheres = [];

        try {
            $callback($this);

            $groupWheres = $this->wheres;

            $this->wheres = $previousWheres;

            if (empty($groupWheres)) {
                return $this;
            }

            $this->wheres[] = [
                'type' => 'group',
                'conditions' => $groupWheres,
                'bool' => $boolean,
            ];

            return $this;

        } catch (\Throwable $e) {
            $this->wheres = $previousWheres;
            $this->params = $previousParams;

            throw $e;
        }
    }


    /**
     * Construye la expresión SQL correspondiente a una colección de condiciones.
     *
     * Procesa recursivamente los grupos anidados y conserva los conectores lógicos
     * definidos para cada condición.
     *
     * @param array $conditions Estructura de condiciones que se convertirá a SQL.
     * @return string Fragmento SQL de las condiciones, sin la palabra WHERE.
     */
    private function buildWhereFrom(array $conditions): string
    {
        if (empty($conditions)) {
            return '';
        }

        $parts = [];

        foreach ($conditions as $index => $condition) {
            if (($condition['type'] ?? 'basic') === 'group') {
                $sql = $this->buildWhereFrom(
                    $condition['conditions']
                );

                if ($sql === '') {
                    continue;
                }

                $sql = '(' . $sql . ')';
            } else {
                $sql = $condition['sql'];
            }

            $boolean = $index === 0
                ? ''
                : ' ' . $condition['bool'] . ' ';

            $parts[] = $boolean . $sql;
        }

        return implode('', $parts);
    }

    /**
     * Genera la cláusula WHERE a partir de las condiciones acumuladas.
     *
     * Si no existen condiciones, devuelve una cadena vacía.
     *
     * @return string Cláusula WHERE completa o cadena vacía.
     */
    private function buildWhere(): string
    {
        if (empty($this->wheres)) {
            return '';
        }

        return ' WHERE ' . $this->buildWhereFrom($this->wheres);
    }

    /**
     * Recupera un segmento paginado de registros junto con los metadatos de paginación.
     *
     * Ejecuta una consulta para contar los registros coincidentes y otra para
     * obtener los elementos de la página solicitada. La cantidad por página se
     * limita al rango admitido por el método.
     *
     * @param int $page Número de página solicitada, comenzando desde 1.
     * @param int $perPage Cantidad de registros por página.
     * @param array $columns Columnas que se desean recuperar. Por defecto, todas.
     * @return array{data: array, meta: array{current_page: int, from: int, has_next: bool, has_prev: bool, last_page: int, per_page: int, to: int, total: int}} Elementos de la página y metadatos de navegación.
     */
    public function paginate(
        int $page = 1,
        int $perPage = 15,
        array $columns = ['*']
    ): array {
        $page = max(1, $page);
        $perPage = max(1, min($perPage, 100));

        $offset = ($page - 1) * $perPage;

        try {
            // Se conserva el estado hasta terminar ambas consultas.
            $where = $this->buildWhere();
            $params = $this->params;

            $countSql = "SELECT COUNT(*) FROM {$this->table}{$where}";

            $countStmt = $this->connection->prepare($countSql);
            $countStmt->execute($params);

            $total = (int) $countStmt->fetchColumn();

            $select = $this->buildSelect($columns);

            $sql = "SELECT {$select} FROM {$this->table}{$where}";

            if (!empty($this->orders)) {
                $sql .= ' ORDER BY ' . implode(', ', $this->orders);
            }

            $sql .= " LIMIT {$perPage} OFFSET {$offset}";

            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);

            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $lastPage = (int) ceil($total / $perPage);

            return [
                'data' => $items,
                'meta' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => $lastPage,
                    'from' => $total > 0 ? $offset + 1 : 0,
                    'to' => min($offset + $perPage, $total),
                    'has_prev' => $page > 1,
                    'has_next' => $page < $lastPage,
                ],
            ];
        } finally {
            $this->reset();
        }
    }

    /**
     * Ejecuta una operación dentro de una transacción de base de datos.
     *
     * Confirma la transacción si el callback finaliza correctamente. Si se produce
     * una excepción o un error, revierte la transacción activa y propaga el error.
     *
     * @param callable $callback Operación que se ejecutará dentro de la transacción.
     * @return mixed Valor devuelto por el callback.
     * @throws \Throwable Propaga cualquier error producido durante la operación.
     */
    public function transaction(callable $callback): mixed
    {
        try {
            $this->connection->beginTransaction();

            $result = $callback($this);

            $this->connection->commit();

            return $result;

        } catch (\Throwable $e) {

            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Establece la cantidad máxima de registros y el desplazamiento de una consulta.
     *
     * Los valores configurados se aplican a la siguiente consulta que utilice
     * esta configuración.
     *
     * @param int $limit Cantidad máxima de registros.
     * @param int $offset Cantidad de registros que se omitirán desde el inicio.
     * @return self Instancia actual para permitir el encadenamiento de métodos.
     * @throws InvalidArgumentException Si alguno de los valores es negativo.
     */
    public function limit(int $limit, int $offset = 0): self
    {
        if ($limit < 0 || $offset < 0) {
            throw new InvalidArgumentException(
                'El límite y el offset no pueden ser negativos.'
            );
        }

        $this->limit = $limit;
        $this->offset = $offset;

        return $this;
    }

    /**
     * Agrega un criterio de ordenamiento a la consulta en construcción.
     *
     * Valida el nombre de la columna y la dirección antes de incorporar el
     * criterio a la cláusula ORDER BY.
     *
     * @param string $column Columna por la que se ordenarán los resultados.
     * @param string $direction Dirección del ordenamiento: ASC o DESC.
     * @return self Instancia actual para permitir el encadenamiento de métodos.
     * @throws InvalidArgumentException Si la columna o la dirección no son válidas.
     */
    public function orderBy(
        string $column,
        string $direction = 'ASC'
    ): self {
        if (
            !preg_match(
                '/^[a-zA-Z_][a-zA-Z0-9_]*(\.[a-zA-Z_][a-zA-Z0-9_]*)?$/',
                $column
            )
        ) {
            throw new InvalidArgumentException(
                "Columna inválida: {$column}"
            );
        }

        $direction = strtoupper($direction);

        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            throw new InvalidArgumentException(
                "Dirección inválida: {$direction}"
            );
        }

        $this->orders[] = "{$column} {$direction}";

        return $this;
    }

    /**
     * Busca un registro por su identificador principal.
     *
     * Recupera como máximo un registro y permite especificar las columnas que
     * se desean incluir en el resultado.
     *
     * @param mixed $id Identificador del registro que se desea buscar.
     * @param array $columns Columnas que se desean recuperar. Por defecto, todas.
     * @return array|null Registro encontrado como arreglo asociativo o null.
     */
    public function find($id, array $columns = ['*']): ?array
    {
        try {
            $select = $this->buildSelect($columns);

            $sql = "SELECT {$select} FROM {$this->table} WHERE id = :id LIMIT 1";

            $stmt = $this->connection->prepare($sql);
            $stmt->execute([':id' => $id]);

            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } finally {
            $this->reset();
        }
    }

    /**
     * Inserta un nuevo registro en la tabla asociada al modelo.
     *
     * Los valores se envían mediante parámetros enlazados. Si el arreglo incluye
     * una clave id, devuelve ese identificador; de lo contrario, intenta obtener
     * el identificador autogenerado por la conexión PDO.
     *
     * @param array $data Datos del nuevo registro, indexados por nombre de columna.
     * @return string|false Identificador del registro insertado o false si no se pudo obtener.
     * @throws InvalidArgumentException Si no se proporcionan datos o hay columnas inválidas.
     */
    public function create(array $data): string|false
    {
        if (empty($data)) {
            throw new InvalidArgumentException(
                'No hay datos para insertar.'
            );
        }

        foreach (array_keys($data) as $column) {
            if (!is_string($column)) {
                throw new InvalidArgumentException(
                    'Nombre de columna inválido.'
                );
            }

            $this->validateIdentifier($column);
        }

        $columns = array_keys($data);
        $placeholders = [];
        $params = [];

        foreach (array_values($data) as $index => $value) {
            $placeholder = ':v' . $index;

            $placeholders[] = $placeholder;
            $params[$placeholder] = $value;
        }

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $stmt = $this->connection->prepare($sql);

        if (!$stmt->execute($params)) {
            return false;
        }

        // Si el ID fue proporcionado, devuelve ese valor (UUID).
        if (isset($data['id'])) {
            return (string) $data['id'];
        }

        // Si no fue proporcionado, recupera el ID autogenerado.
        $id = $this->connection->lastInsertId();

        return $id !== false && $id !== '' ? $id : false;
    }

    /**
     * Actualiza los campos de un registro identificado por su clave id.
     *
     * Valida los nombres de las columnas y utiliza parámetros enlazados para
     * enviar tanto los nuevos valores como el identificador del registro.
     *
     * @param mixed $id Identificador del registro que se actualizará.
     * @param array $data Campos y valores que se desean actualizar.
     * @return bool Indica si la ejecución de la sentencia fue exitosa.
     * @throws InvalidArgumentException Si no hay datos o se proporciona una columna inválida.
     */
    public function update($id, array $data): bool
    {
        if (empty($data)) {
            throw new InvalidArgumentException(
                'No hay datos para actualizar.'
            );
        }

        foreach (array_keys($data) as $column) {
            if (!is_string($column)) {
                throw new InvalidArgumentException(
                    'Nombre de columna inválido.'
                );
            }

            $this->validateIdentifier($column);
        }

        $sets = [];
        $params = [];

        foreach (array_values($data) as $index => $value) {
            $column = array_keys($data)[$index];
            $placeholder = ':v' . $index;

            $sets[] = "{$column} = {$placeholder}";
            $params[$placeholder] = $value;
        }

        $params[':id'] = $id;

        $sql = sprintf(
            'UPDATE %s SET %s WHERE id = :id',
            $this->table,
            implode(', ', $sets)
        );

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute($params);
    }

    /**
     * Elimina de la tabla el registro que coincide con el identificador indicado.
     *
     * Registra el error en el log y vuelve a lanzar cualquier PDOException
     * producida durante la preparación o ejecución de la consulta.
     *
     * @param mixed $id Identificador del registro que se eliminará.
     * @return bool Indica si la ejecución de la sentencia fue exitosa.
     * @throws PDOException Si se produce un error durante la operación.
     */
    public function delete($id)
    {
        try {
            $query = "DELETE FROM {$this->table} WHERE id = :id";
            $stm = $this->connection->prepare($query);
            $stm->bindParam(':id', $id);
            return $stm->execute();
        } catch (PDOException $e) {
            error_log("Error en {$this->table}" . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Recupera los registros relacionados mediante una relación uno a muchos.
     *
     * Busca en la tabla relacionada todos los registros cuya clave foránea
     * coincide con el identificador del registro principal.
     *
     * @param string $relatedTable Nombre de la tabla relacionada.
     * @param string $foreignKey Nombre de la columna que contiene la clave foránea.
     * @param mixed $parentId Identificador del registro principal.
     * @param array $columns Columnas que se desean recuperar. Por defecto, todas.
     * @return array Registros relacionados como arreglos asociativos.
     * @throws InvalidArgumentException Si el nombre de tabla o la clave no son válidos.
     */
    public function hasMany(
        string $relatedTable,
        string $foreignKey,
        $parentId,
        array $columns = ['*']
    ): array {
        $this->validateTableName($relatedTable);
        $this->validateIdentifier($foreignKey);

        $select = $this->buildSelect($columns);

        $sql = "SELECT {$select}
            FROM {$relatedTable}
            WHERE {$foreignKey} = :parent_id";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':parent_id' => $parentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Recupera el registro propietario al que pertenece el registro actual.
     *
     * Busca un único registro en la tabla relacionada utilizando el valor de
     * clave foránea recibido y la columna id de la tabla relacionada.
     *
     * @param string $relatedTable Nombre de la tabla relacionada.
     * @param mixed $foreignKeyValue Valor de la clave foránea que identifica al registro relacionado.
     * @param array $columns Columnas que se desean recuperar. Por defecto, todas.
     * @return array|null Registro relacionado como arreglo asociativo o null.
     * @throws InvalidArgumentException Si el nombre de la tabla no es válido.
     */
    public function belongsTo(
        string $relatedTable,
        $foreignKeyValue,
        array $columns = ['*']
    ): ?array {
        $this->validateTableName($relatedTable);

        $select = $this->buildSelect($columns);

        $sql = "SELECT {$select}
            FROM {$relatedTable}
            WHERE id = :id
            LIMIT 1";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $foreignKeyValue]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Recupera registros asociados mediante una relación muchos a muchos.
     *
     * Consulta la tabla relacionada mediante un INNER JOIN con la tabla pivote,
     * utilizando las claves indicadas para identificar la asociación.
     *
     * @param string $relatedTable Nombre de la tabla que contiene los registros relacionados.
     * @param string $pivotTable Nombre de la tabla intermedia o pivote.
     * @param string $foreignPivotKey Columna de la tabla pivote que referencia al registro principal.
     * @param string $relatedPivotKey Columna de la tabla pivote que referencia al registro relacionado.
     * @param mixed $parentId Identificador del registro principal.
     * @param array $columns Columnas de la tabla relacionada que se desean recuperar.
     * @return array Registros relacionados como arreglos asociativos.
     * @throws InvalidArgumentException Si alguna tabla, clave o columna no es válida.
     */
    public function belongsToMany(
        string $relatedTable,
        string $pivotTable,
        string $foreignPivotKey,
        string $relatedPivotKey,
        $parentId,
        array $columns = ['*']
    ): array {
        $this->validateTableName($relatedTable);
        $this->validateTableName($pivotTable);
        $this->validateIdentifier($foreignPivotKey);
        $this->validateIdentifier($relatedPivotKey);

        if (empty($columns) || $columns === ['*']) {
            $select = 'r.*';
        } else {
            $clean = [];

            foreach ($columns as $column) {
                if (!is_string($column)) {
                    throw new InvalidArgumentException(
                        'Columna inválida en relación.'
                    );
                }

                $column = trim($column);

                if (
                    !preg_match(
                        '/^[a-zA-Z_][a-zA-Z0-9_]*(\s+AS\s+[a-zA-Z_][a-zA-Z0-9_]*)?$/i',
                        $column
                    )
                ) {
                    throw new InvalidArgumentException(
                        "Columna inválida: {$column}"
                    );
                }

                $clean[] = 'r.' . $column;
            }

            $select = implode(', ', $clean);
        }

        $sql = "
        SELECT {$select}
        FROM {$relatedTable} r
        INNER JOIN {$pivotTable} p
            ON r.id = p.{$relatedPivotKey}
        WHERE p.{$foreignPivotKey} = :parent_id
    ";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':parent_id' => $parentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Adjunta a cada registro una colección de elementos de una relación uno a muchos.
     *
     * Obtiene en una única consulta los registros relacionados con las claves
     * locales recibidas, los agrupa por clave foránea y agrega cada colección
     * al arreglo principal bajo el alias indicado.
     *
     * @param array $rows Registros principales a los que se adjuntarán las relaciones.
     * @param string $relatedTable Tabla que contiene los registros relacionados.
     * @param string $foreignKeyCol Columna foránea que referencia al registro principal.
     * @param string $as Clave bajo la que se incorporará la colección relacionada.
     * @param string $localKey Clave de cada registro principal utilizada para relacionar los datos.
     * @param array $columns Columnas de los registros relacionados que se desean recuperar.
     * @return array Registros principales con la colección relacionada adjunta.
     * @throws InvalidArgumentException Si falta la clave local o algún identificador no es válido.
     * @throws \RuntimeException Si no se puede recuperar la clave foránea necesaria para agrupar.
     */
    public function attachHasMany(
        array $rows,
        string $relatedTable,
        string $foreignKeyCol,
        string $as,
        string $localKey = 'id',
        array $columns = ['*']
    ): array {
        if (empty($rows)) {
            return $rows;
        }

        $this->validateTableName($relatedTable);
        $this->validateIdentifier($foreignKeyCol);
        $this->validateIdentifier($localKey);

        foreach ($rows as $row) {
            if (!array_key_exists($localKey, $row)) {
                throw new InvalidArgumentException(
                    "Falta la clave local {$localKey} en los registros."
                );
            }
        }

        $ids = array_values(array_unique(
            array_filter(
                array_column($rows, $localKey),
                static fn($id) => $id !== null
            )
        ));

        if (empty($ids)) {
            foreach ($rows as &$row) {
                $row[$as] = [];
            }
            unset($row);

            return $rows;
        }

        $selectAll = empty($columns) || $columns === ['*'];
        $selected = $columns;

        if (!$selectAll && !in_array($foreignKeyCol, $selected, true)) {
            $selected[] = $foreignKeyCol;
        }

        $select = $this->buildSelect($selected);

        $placeholders = [];
        $params = [];

        foreach ($ids as $index => $id) {
            $placeholder = ':ah' . $index;
            $placeholders[] = $placeholder;
            $params[$placeholder] = $id;
        }

        $sql = "SELECT {$select}
            FROM {$relatedTable}
            WHERE {$foreignKeyCol} IN (" .
            implode(', ', $placeholders) . ')';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);

        $grouped = [];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $related) {
            if (!array_key_exists($foreignKeyCol, $related)) {
                throw new \RuntimeException(
                    "No se pudo obtener la clave {$foreignKeyCol}."
                );
            }

            $grouped[$related[$foreignKeyCol]][] = $related;
        }

        foreach ($rows as &$row) {
            $row[$as] = $grouped[$row[$localKey]] ?? [];

            if (
                !$selectAll &&
                !in_array($foreignKeyCol, $columns, true)
            ) {
                foreach ($row[$as] as &$related) {
                    unset($related[$foreignKeyCol]);
                }
                unset($related);
            }
        }

        unset($row);

        return $rows;
    }

    /**
     * Adjunta a cada registro el elemento correspondiente de una relación pertenece a.
     *
     * Obtiene los registros relacionados en una única consulta, los indexa por
     * su clave propietaria y agrega el elemento correspondiente a cada registro
     * principal bajo el alias indicado.
     *
     * @param array $rows Registros principales a los que se adjuntará la relación.
     * @param string $relatedTable Tabla que contiene los registros relacionados.
     * @param string $foreignKeyCol Columna del registro principal que contiene la clave foránea.
     * @param string $as Clave bajo la que se incorporará el registro relacionado.
     * @param string $ownerKey Clave del registro relacionado utilizada para resolver la asociación.
     * @param array $columns Columnas del registro relacionado que se desean recuperar.
     * @return array Registros principales con el elemento relacionado adjunto o null.
     * @throws InvalidArgumentException Si falta la clave foránea o algún identificador no es válido.
     * @throws \RuntimeException Si no se puede recuperar la clave propietaria necesaria.
     */
    public function attachBelongsTo(
        array $rows,
        string $relatedTable,
        string $foreignKeyCol,
        string $as,
        string $ownerKey = 'id',
        array $columns = ['*']
    ): array {
        if (empty($rows)) {
            return $rows;
        }

        $this->validateTableName($relatedTable);
        $this->validateIdentifier($foreignKeyCol);
        $this->validateIdentifier($ownerKey);

        foreach ($rows as $row) {
            if (!array_key_exists($foreignKeyCol, $row)) {
                throw new InvalidArgumentException(
                    "Falta la clave {$foreignKeyCol} en los registros."
                );
            }
        }

        $ids = array_values(array_unique(
            array_filter(
                array_column($rows, $foreignKeyCol),
                static fn($id) => $id !== null
            )
        ));

        if (empty($ids)) {
            foreach ($rows as &$row) {
                $row[$as] = null;
            }
            unset($row);

            return $rows;
        }

        $selectAll = empty($columns) || $columns === ['*'];
        $selected = $columns;

        if (!$selectAll && !in_array($ownerKey, $selected, true)) {
            $selected[] = $ownerKey;
        }

        $select = $this->buildSelect($selected);

        $placeholders = [];
        $params = [];

        foreach ($ids as $index => $id) {
            $placeholder = ':ab' . $index;
            $placeholders[] = $placeholder;
            $params[$placeholder] = $id;
        }

        $sql = "SELECT {$select}
            FROM {$relatedTable}
            WHERE {$ownerKey} IN (" .
            implode(', ', $placeholders) . ')';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);

        $byId = [];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $related) {
            if (!array_key_exists($ownerKey, $related)) {
                throw new \RuntimeException(
                    "No se pudo obtener la clave {$ownerKey}."
                );
            }

            $byId[$related[$ownerKey]] = $related;
        }

        foreach ($rows as &$row) {
            $id = $row[$foreignKeyCol];
            $row[$as] = $id === null ? null : ($byId[$id] ?? null);

            if (
                !$selectAll &&
                !in_array($ownerKey, $columns, true) &&
                is_array($row[$as])
            ) {
                unset($row[$as][$ownerKey]);
            }
        }

        unset($row);

        return $rows;
    }

    /**
     * Prepara y ejecuta una sentencia SQL personalizada con sus parámetros.
     *
     * Devuelve el objeto PDOStatement para permitir consultar información
     * adicional de la ejecución, como la cantidad de filas afectadas.
     *
     * Ejemplo de uso:
     *
     * $stmt = $this->product->statement(
     *     'UPDATE products SET stock = stock - :qty
     *      WHERE id = :id AND active = 1 AND stock >= :qty',
     *     [':qty' => $qty, ':id' => $productoId]
     * );
     *
     * if ($stmt->rowCount() === 0) {
     *     throw new RuntimeException('Sin stock o producto inactivo');
     * }
     *
     * @param string $sql Sentencia SQL que se desea ejecutar.
     * @param array $params Valores que se enlazarán con los parámetros de la sentencia.
     * @return \PDOStatement Sentencia preparada y ejecutada.
     * @throws PDOException Si PDO produce un error durante la operación.
     */
    public function statement(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Valida y construye la lista de columnas de una cláusula SELECT.
     *
     * Devuelve todas las columnas cuando la lista está vacía o contiene '*'.
     * Para una selección específica, comprueba que cada elemento tenga un
     * formato de identificador admitido antes de unirlo en la expresión SQL.
     *
     * @param array $params Lista de columnas solicitadas.
     * @return string Expresión de columnas para la cláusula SELECT.
     * @throws InvalidArgumentException Si una columna no es un string o no cumple el formato permitido.
     */
    private function buildSelect(array $params): string
    {
        if (empty($params) || $params === ['*']) {
            return '*';
        }

        $clean = [];

        foreach ($params as $column) {
            if (!is_string($column)) {
                throw new InvalidArgumentException(
                    'Las columnas de SELECT deben ser strings.'
                );
            }

            $column = trim($column);

            if (
                !preg_match(
                    '/^[a-zA-Z_][a-zA-Z0-9_]*(\.[a-zA-Z_][a-zA-Z0-9_]*)?(\s+AS\s+[a-zA-Z_][a-zA-Z0-9_]*)?$/i',
                    $column
                )
            ) {
                throw new InvalidArgumentException(
                    "Columna inválida en SELECT: {$column}"
                );
            }

            $clean[] = $column;
        }

        return implode(', ', $clean);
    }


    /**
     * Comprueba que una cadena cumpla el formato admitido para un identificador SQL.
     *
     * Acepta identificadores que comienzan con una letra o guion bajo y continúan
     * con letras, números o guiones bajos.
     *
     * @param string $identifier Identificador que se desea validar.
     * @return void
     * @throws InvalidArgumentException Si el identificador no cumple el formato permitido.
     */
    private function validateIdentifier(string $identifier): void
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $identifier)) {
            throw new InvalidArgumentException(
                "Identificador SQL inválido: {$identifier}"
            );
        }
    }

    /**
     * Valida el formato del nombre de una tabla SQL.
     *
     * Admite un identificador simple o un nombre calificado con un único
     * separador de esquema, de acuerdo con el patrón definido por el método.
     *
     * @param string $table Nombre de tabla que se desea validar.
     * @return void
     * @throws InvalidArgumentException Si el nombre no cumple el formato permitido.
     */
    private function validateTableName(string $table): void
    {
        if (
            !preg_match(
                '/^[a-zA-Z_][a-zA-Z0-9_]*(\.[a-zA-Z_][a-zA-Z0-9_]*)?$/',
                $table
            )
        ) {
            throw new InvalidArgumentException(
                "Nombre de tabla inválido: {$table}"
            );
        }
    }

    /**
     * Restablece los criterios y parámetros acumulados para construir consultas.
     *
     * Limpia las condiciones, los valores enlazados, los criterios de ordenamiento
     * y los límites configurados para evitar que se reutilicen en otra consulta.
     *
     * @return void
     */
    private function reset(): void
    {
        $this->wheres = [];
        $this->params = [];
        $this->orders = [];
        $this->limit = null;
        $this->offset = null;
    }

}