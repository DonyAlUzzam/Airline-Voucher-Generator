import { useState } from "react";
import {
    checkVoucher,
    generateVoucher,
} from "../services/voucherService";

export default function VoucherForm() {

    const [form, setForm] = useState({
        name: "",
        id: "",
        flightNumber: "",
        date: "",
        aircraft: "",
    });

    const [loading, setLoading] = useState(false);

    const [error, setError] = useState("");

    const [seats, setSeats] = useState([]);

    const handleChange = (e) => {

        setForm({
            ...form,
            [e.target.name]: e.target.value,
        });
    };

    const handleSubmit = async (e) => {

        e.preventDefault();

        setLoading(true);

        setError("");

        setSeats([]);

        try {

            const checkResponse =
                await checkVoucher(
                    form.flightNumber,
                    form.date
                );

            if (checkResponse.exists) {

                setError(
                    "Vouchers already generated for this flight and date."
                );

                setLoading(false);

                return;
            }

            const generateResponse =
                await generateVoucher(form);

            setSeats(
                generateResponse.data.seats
            );

        } catch (err) {

            if (err.response?.data?.message) {

                setError(
                    err.response.data.message
                );

            } else {

                setError(
                    "Something went wrong."
                );
            }

        } finally {

            setLoading(false);
        }
    };

    return (
        <div className="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-8">

            <h1 className="text-3xl font-bold mb-6 text-center">
                Airline Voucher Generator
            </h1>

            <form
                onSubmit={handleSubmit}
                className="space-y-5"
            >

                <div>
                    <label className="block mb-2 font-medium">
                        Crew Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value={form.name}
                        onChange={handleChange}
                        className="w-full border rounded-lg px-4 py-3"
                        required
                    />
                </div>

                <div>
                    <label className="block mb-2 font-medium">
                        Crew ID
                    </label>

                    <input
                        type="text"
                        name="id"
                        value={form.id}
                        onChange={handleChange}
                        className="w-full border rounded-lg px-4 py-3"
                        required
                    />
                </div>

                <div>
                    <label className="block mb-2 font-medium">
                        Flight Number
                    </label>

                    <input
                        type="text"
                        name="flightNumber"
                        value={form.flightNumber}
                        onChange={handleChange}
                        className="w-full border rounded-lg px-4 py-3"
                        required
                    />
                </div>

                <div>
                    <label className="block mb-2 font-medium">
                        Flight Date
                    </label>

                    <input
                        type="date"
                        name="date"
                        value={form.date}
                        onChange={handleChange}
                        className="w-full border rounded-lg px-4 py-3"
                        required
                    />
                </div>

                <div>
                    <label className="block mb-2 font-medium">
                        Aircraft Type
                    </label>

                    <select
                        name="aircraft"
                        value={form.aircraft}
                        onChange={handleChange}
                        className="w-full border rounded-lg px-4 py-3"
                        required
                    >
                        <option value="">
                            Select Aircraft
                        </option>

                        <option value="ATR">
                            ATR
                        </option>

                        <option value="Airbus 320">
                            Airbus 320
                        </option>

                        <option value="Boeing 737 Max">
                            Boeing 737 Max
                        </option>
                    </select>
                </div>

                <button
                    type="submit"
                    disabled={loading}
                    className={`w-full py-3 rounded-lg text-white ${
                                loading
                                    ? "bg-gray-400 cursor-not-allowed"
                                    : "bg-black hover:opacity-90"
                            }`}
                >
                    {loading
                        ? "Generating..."
                        : "Generate Vouchers"}
                </button>
            </form>

            {error && (

                <div className="mt-6 bg-red-100 text-red-700 p-4 rounded-lg">
                    {error}
                </div>
            )}

            {seats.length > 0 && (

                <div className="mt-8">

                    <h2 className="text-2xl font-bold mb-4">
                        Generated Seats
                    </h2>

                    <div className="grid grid-cols-3 gap-4">

                        {seats.map((seat) => (

                            <div
                                key={seat}
                                className="bg-black text-white text-center py-6 rounded-xl text-2xl font-bold"
                            >
                                {seat}
                            </div>
                        ))}
                    </div>
                </div>
            )}
        </div>
    );
}