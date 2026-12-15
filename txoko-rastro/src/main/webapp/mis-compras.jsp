<%@ page contentType="text/html;charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<%@ taglib prefix="fmt" uri="jakarta.tags.fmt" %>
<%@ taglib prefix="t" tagdir="/WEB-INF/tags" %>
<%@ include file="/WEB-INF/jspf/datos-ejemplo.jspf" %>
<t:pagina titulo="Mis compras">
    <t:miEspacio activa="compras"/>
    <c:if test="${param.nuevo == '1'}">
        <div class="aviso aviso-ok" role="status">¡Pedido realizado! Tu pedido nº 1042 se ha registrado correctamente.</div>
    </c:if>
    <div class="tarjeta tarjeta-sin-padding tabla-caja">
        <table>
            <thead><tr><th>Pedido</th><th>Fecha</th><th>Libros</th><th>Total</th><th>Estado</th></tr></thead>
            <tbody>
                <tr><td><strong>#1042</strong></td><td>09/12/2026</td><td><a href="libro.jsp?id=1">Obabakoak</a>, <a href="libro.jsp?id=2">El camino</a></td><td>13,50 €</td><td><span class="estado">Pendiente</span></td></tr>
                <tr><td><strong>#1031</strong></td><td>28/11/2026</td><td><a href="libro.jsp?id=4">Java para todos</a></td><td>15,00 €</td><td><span class="estado">Completado</span></td></tr>
            </tbody>
        </table>
    </div>
</t:pagina>
