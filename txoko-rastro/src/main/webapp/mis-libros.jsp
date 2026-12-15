<%@ page contentType="text/html;charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<%@ taglib prefix="fmt" uri="jakarta.tags.fmt" %>
<%@ taglib prefix="t" tagdir="/WEB-INF/tags" %>
<%@ include file="/WEB-INF/jspf/datos-ejemplo.jspf" %>
<t:pagina titulo="Mis libros en venta">
    <t:miEspacio activa="libros"/>
    <div class="tarjeta tarjeta-sin-padding tabla-caja">
        <table>
            <thead><tr><th><span class="solo-lectores">Portada</span></th><th>Título</th><th>Precio</th><th>Estado</th><th>Disponibilidad</th><th><span class="solo-lectores">Acciones</span></th></tr></thead>
            <tbody>
                <%-- De ejemplo: como si estos libros fueran del usuario --%>
                <c:forEach var="l" items="${libros}" end="2">
                    <c:set var="vendido" value="${l.id == 2}"/>
                    <tr>
                        <td><div class="mini mini-tabla" style="background:${l.color}"></div></td>
                        <td><strong><c:out value="${l.titulo}"/></strong><div class="sl"><c:out value="${l.autor}"/></div></td>
                        <td><fmt:formatNumber value="${l.precio}" pattern="#,##0.00 €"/></td>
                        <td><span class="estado">${l.estado}</span></td>
                        <td class="${vendido ? 'sl' : 'ok'}">${vendido ? 'Vendido' : 'En venta'}</td>
                        <td>
                            <c:choose>
                                <c:when test="${vendido}"><a href="libro.jsp?id=${l.id}">Ver ficha</a></c:when>
                                <c:otherwise><a href="vender.jsp?id=${l.id}">Editar</a> · <a href="mis-libros.jsp">Retirar</a></c:otherwise>
                            </c:choose>
                        </td>
                    </tr>
                </c:forEach>
            </tbody>
        </table>
    </div>
    <p><a class="btn btn-rastro" href="vender.jsp">Vender otro libro</a></p>
</t:pagina>
