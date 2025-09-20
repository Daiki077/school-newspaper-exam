<?php  

require_once 'Database.php';

/**
 * Class for handling Category-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Category extends Database {
    
    /**
     * Creates a new category.
     * @param string $name The category name.
     * @param string|null $description The category description.
     * @return int The ID of the newly created category.
     */
    public function createCategory($name, $description = null) {
        $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$name, $description]);
    }

    /**
     * Retrieves categories from the database.
     * @param int|null $id The category ID to retrieve, or null for all categories.
     * @return array
     */
    public function getCategories($id = null) {
        if ($id) {
            $sql = "SELECT * FROM categories WHERE category_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }

    /**
     * Updates a category.
     * @param int $id The category ID to update.
     * @param string $name The new name.
     * @param string|null $description The new description.
     * @return int The number of affected rows.
     */
    public function updateCategory($id, $name, $description = null) {
        $sql = "UPDATE categories SET name = ?, description = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$name, $description, $id]);
    }

    /**
     * Deletes a category.
     * @param int $id The category ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteCategory($id) {
        // First, set all articles with this category to NULL
        $sql = "UPDATE articles SET category_id = NULL WHERE category_id = ?";
        $this->executeNonQuery($sql, [$id]);
        
        // Then delete the category
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    /**
     * Checks if a category with the same name already exists.
     * @param string $name The category name.
     * @param int|null $exclude_id Category ID to exclude from check (for updates).
     * @return bool True if duplicate exists, false otherwise.
     */
    public function isDuplicateCategory($name, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM categories WHERE name = ? AND category_id != ?";
            $result = $this->executeQuerySingle($sql, [$name, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM categories WHERE name = ?";
            $result = $this->executeQuerySingle($sql, [$name]);
        }
        return $result['count'] > 0;
    }

    /**
     * Gets the count of articles in each category.
     * @return array Array with category info and article counts.
     */
    public function getCategoriesWithCounts() {
        $sql = "SELECT c.*, COUNT(a.article_id) as article_count 
                FROM categories c 
                LEFT JOIN articles a ON c.category_id = a.category_id 
                GROUP BY c.category_id 
                ORDER BY c.name ASC";
        return $this->executeQuery($sql);
    }
}
?>

