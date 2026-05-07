import api from "./api";

export const checkVoucher = async (
    flightNumber,
    date
) => {

    const response = await api.post(
        "/check",
        {
            flightNumber,
            date,
        }
    );

    return response.data;
};

export const generateVoucher = async (
    payload
) => {

    const response = await api.post(
        "/generate",
        payload
    );

    return response.data;
};