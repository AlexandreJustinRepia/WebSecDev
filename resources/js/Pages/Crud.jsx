import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { useState, useEffect } from "react";
import axios from "axios";
import AddItemModal from "@/Components/Crud/AddItemModal";
import ItemsTable from "@/Components/Crud/ItemsTable";

export default function CrudMain() {
  const [items, setItems] = useState([]);
  const [isModalOpen, setIsModalOpen] = useState(false);

  const fetchItems = async () => {
    try {
      const res = await axios.get("/api/items");
      setItems(res.data);
    } catch (err) {
      console.error(err);
    }
  };

  useEffect(() => {
    fetchItems();
  }, []);

  const handleSaveItem = async (formData) => {
    try {
      await axios.post("/crud/add", formData);
      fetchItems(); // Refresh table
      setIsModalOpen(false);
    } catch (err) {
      console.error(err);
      alert("Failed to add item");
    }
  };

  return (
    <AuthenticatedLayout>
      <div className="min-h-screen bg-gray-100 p-8">
        <div className="max-w-5xl mx-auto bg-white shadow rounded-xl p-6 space-y-6">
          
          {/* HEADER */}
          <div className="flex items-center justify-between">
            <h1 className="text-2xl font-bold">Items (CRUD)</h1>

            <button
              className="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
              onClick={() => setIsModalOpen(true)}
            >
              + Add Item
            </button>
          </div>

          {/* ADD ITEM MODAL */}
          <AddItemModal
            isOpen={isModalOpen}
            onClose={() => setIsModalOpen(false)}
            onSave={handleSaveItem}
          />

          {/* TABLE */}
          <ItemsTable items={items} />

        </div>
      </div>
    </AuthenticatedLayout>
  );
}
