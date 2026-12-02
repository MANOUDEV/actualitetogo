import axios from 'axios'

const API_URL = '/api/captcha'

function getErrorMessage(error) {
    return (
        error.response?.data?.message ||
        error.message ||
        'Une erreur est survenue.'
    )
}

export default {
    async getChallenge() {
        try {
            const response = await axios.get(
                `${API_URL}/puzzle`
            )

            return response.data
        } catch (error) {
            throw new Error(
                getErrorMessage(error)
            )
        }
    },

    async verifyChallenge(payload) {
        try {
            const response = await axios.post(
                `${API_URL}/puzzle/verify`,
                payload
            )

            return response.data
        } catch (error) {
            const customError = new Error(
                getErrorMessage(error)
            )

            customError.status =
                error.response?.status

            customError.data =
                error.response?.data

            throw customError
        }
    },
}